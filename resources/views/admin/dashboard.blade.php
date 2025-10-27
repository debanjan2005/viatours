@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
    <p class="text-gray-600 dark:text-gray-400">Welcome back, {{ Auth::user()->name }}!</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Total Bookings</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_bookings'] }}</p>
            </div>
            <div class="w-12 h-12 bg-sherpa-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-sherpa-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Total Revenue</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">${{ number_format($stats['total_revenue'], 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-avocado-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-avocado-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Total Tours</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_tours'] }}</p>
            </div>
            <div class="w-12 h-12 bg-summer-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-summer-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Total Users</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_users'] }}</p>
            </div>
            <div class="w-12 h-12 bg-dark-salmon-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-dark-salmon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Bookings -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Recent Bookings</h2>
        <div class="space-y-4">
            @forelse($recentBookings as $booking)
                <div class="flex items-center justify-between border-b dark:border-gray-700 pb-4 last:border-b-0">
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->user->name }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $booking->tour->title }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full {{ $booking->status === 'confirmed' ? 'bg-avocado-green-100 text-avocado-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No recent bookings</p>
            @endforelse
        </div>
    </div>

    <!-- Top Tours -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Top Selling Tours</h2>
        <div class="space-y-4">
            @forelse($topTours as $tour)
                <div class="flex items-center justify-between border-b dark:border-gray-700 pb-4 last:border-b-0">
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ Str::limit($tour->title, 40) }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $tour->bookings_count }} bookings</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No tours available</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
