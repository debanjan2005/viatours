<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function bookings(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());

        $bookings = Booking::with(['user', 'tour'])
            ->whereBetween('booking_date', [$startDate, $endDate])
            ->get();

        $stats = [
            'total_bookings' => $bookings->count(),
            'total_revenue' => $bookings->where('payment_status', 'paid')->sum('final_amount'),
            'total_tax' => $bookings->where('payment_status', 'paid')->sum('tax_amount'),
            'total_discount' => $bookings->sum('discount_amount'),
        ];

        return view('admin.reports.bookings', compact('bookings', 'stats', 'startDate', 'endDate'));
    }

    public function revenue(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $monthlyRevenue = Booking::where('payment_status', 'paid')
            ->select(
                DB::raw('MONTH(booking_date) as month'),
                DB::raw('COUNT(*) as bookings'),
                DB::raw('SUM(final_amount) as revenue'),
                DB::raw('SUM(tax_amount) as tax')
            )
            ->whereYear('booking_date', $year)
            ->groupBy('month')
            ->get();

        $totalRevenue = $monthlyRevenue->sum('revenue');
        $totalTax = $monthlyRevenue->sum('tax');

        return view('admin.reports.revenue', compact('monthlyRevenue', 'totalRevenue', 'totalTax', 'year'));
    }

    public function topTours(Request $request)
    {
        $limit = $request->get('limit', 10);

        $topTours = Tour::withCount('bookings')
            ->withSum('bookings', 'final_amount')
            ->orderBy('bookings_count', 'desc')
            ->take($limit)
            ->get();

        return view('admin.reports.top-tours', compact('topTours'));
    }

    public function customerActivity(Request $request)
    {
        $topCustomers = User::where('role', 'user')
            ->withCount('bookings')
            ->withSum('bookings', 'final_amount')
            ->having('bookings_count', '>', 0)
            ->orderBy('bookings_count', 'desc')
            ->take(20)
            ->get();

        return view('admin.reports.customer-activity', compact('topCustomers'));
    }
}
