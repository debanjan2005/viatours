<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'total_revenue' => Booking::where('payment_status', 'paid')->sum('final_amount'),
            'total_tours' => Tour::count(),
            'total_users' => User::where('role', 'user')->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
        ];

        // Recent bookings
        $recentBookings = Booking::with(['user', 'tour'])
            ->latest()
            ->take(10)
            ->get();

        // Top selling tours
        $topTours = Tour::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        // Monthly revenue chart data
        $monthlyRevenue = Booking::where('payment_status', 'paid')
            ->select(
                DB::raw('MONTH(booking_date) as month'),
                DB::raw('SUM(final_amount) as revenue')
            )
            ->whereYear('booking_date', date('Y'))
            ->groupBy('month')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'topTours', 'monthlyRevenue'));
    }
}
