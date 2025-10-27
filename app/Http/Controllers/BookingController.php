<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use App\Models\TourDate;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Request $request, $tourId)
    {
        $tour = Tour::findOrFail($tourId);
        $tourDate = null;

        if ($request->filled('date_id')) {
            $tourDate = TourDate::findOrFail($request->date_id);
        }

        return view('bookings.create', compact('tour', 'tourDate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'tour_date_id' => 'required|exists:tour_dates,id',
            'number_of_travelers' => 'required|integer|min:1',
            'traveler_details' => 'required|array',
            'special_requests' => 'nullable|string',
        ]);

        $tour = Tour::findOrFail($validated['tour_id']);
        $tourDate = TourDate::findOrFail($validated['tour_date_id']);

        // Check availability
        if ($tourDate->getRemainingSlots() < $validated['number_of_travelers']) {
            return back()->with('error', 'Not enough slots available.');
        }

        $totalAmount = $tour->price_per_person * $validated['number_of_travelers'];
        $discountAmount = 0;
        $couponCode = null;

        // Apply coupon if provided
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', $request->coupon_code)->first();
            if ($coupon && $coupon->isValid()) {
                $discountAmount = $coupon->calculateDiscount($totalAmount, $tour->id, $tour->category_id);
                $couponCode = $coupon->code;
            }
        }

        // Calculate tax (assuming 18% GST)
        $taxRate = 0.18;
        $taxAmount = ($totalAmount - $discountAmount) * $taxRate;
        $finalAmount = $totalAmount - $discountAmount + $taxAmount;

        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'booking_id' => Booking::generateBookingId(),
                'user_id' => auth()->id(),
                'tour_id' => $tour->id,
                'tour_date_id' => $tourDate->id,
                'number_of_travelers' => $validated['number_of_travelers'],
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'final_amount' => $finalAmount,
                'coupon_code' => $couponCode,
                'traveler_details' => $validated['traveler_details'],
                'special_requests' => $validated['special_requests'] ?? null,
                'booking_date' => now(),
            ]);

            // Update tour date slots
            $tourDate->increment('booked_slots', $validated['number_of_travelers']);

            // Update coupon usage
            if ($couponCode) {
                Coupon::where('code', $couponCode)->increment('used_count');
            }

            DB::commit();

            // Redirect to payment
            return redirect()->route('bookings.payment', $booking->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Booking failed. Please try again.');
        }
    }

    public function payment($bookingId)
    {
        $booking = Booking::with(['tour', 'tourDate'])->findOrFail($bookingId);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('bookings.payment', compact('booking'));
    }

    public function processPayment(Request $request, $bookingId)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string',
            'payment_id' => 'required|string',
        ]);

        $booking = Booking::findOrFail($bookingId);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $booking->update([
            'payment_method' => $validated['payment_method'],
            'payment_id' => $validated['payment_id'],
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        return redirect()->route('bookings.confirmation', $booking->id);
    }

    public function confirmation($bookingId)
    {
        $booking = Booking::with(['tour', 'tourDate', 'user'])->findOrFail($bookingId);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('bookings.confirmation', compact('booking'));
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['tour', 'tourDate'])
            ->latest()
            ->paginate(10);

        return view('bookings.my-bookings', compact('bookings'));
    }

    public function show($bookingId)
    {
        $booking = Booking::with(['tour', 'tourDate'])->findOrFail($bookingId);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('bookings.show', compact('booking'));
    }

    public function downloadInvoice($bookingId)
    {
        $booking = Booking::with(['tour', 'tourDate', 'user'])->findOrFail($bookingId);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('bookings.invoice', compact('booking'));
        return $pdf->download('invoice-' . $booking->booking_id . '.pdf');
    }

    public function cancel($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Booking is already cancelled.');
        }

        DB::beginTransaction();
        try {
            $booking->update(['status' => 'cancelled']);

            // Release tour date slots
            $booking->tourDate->decrement('booked_slots', $booking->number_of_travelers);

            DB::commit();

            return back()->with('success', 'Booking cancelled successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to cancel booking.');
        }
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
            'tour_id' => 'required|exists:tours,id',
            'amount' => 'required|numeric',
        ]);

        $coupon = Coupon::where('code', $request->coupon_code)->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid coupon code.']);
        }

        if (!$coupon->isValid()) {
            return response()->json(['success' => false, 'message' => 'Coupon is not valid or has expired.']);
        }

        $tour = Tour::findOrFail($request->tour_id);
        $discount = $coupon->calculateDiscount($request->amount, $tour->id, $tour->category_id);

        if ($discount <= 0) {
            return response()->json(['success' => false, 'message' => 'Coupon is not applicable for this tour.']);
        }

        return response()->json([
            'success' => true,
            'discount' => $discount,
            'message' => 'Coupon applied successfully!',
        ]);
    }
}
