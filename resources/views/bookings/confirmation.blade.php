@extends('layouts.app')

@section('title', 'Booking Confirmed - Viatours')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 text-center">
        <!-- Success Icon -->
        <div class="w-20 h-20 bg-avocado-green-100 dark:bg-avocado-green-900 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-avocado-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Booking Confirmed!</h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">Thank you for booking with Viatours</p>

        <!-- Booking Details -->
        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 mb-8 text-left">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Booking Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Booking ID</p>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->booking_id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Tour</p>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->tour->title }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Start Date</p>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->tourDate->start_date->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">End Date</p>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->tourDate->end_date->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Travelers</p>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->number_of_travelers }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Paid</p>
                    <p class="font-semibold text-sherpa-blue dark:text-summer-blue">${{ number_format($booking->final_amount, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('bookings.invoice', $booking->id) }}" class="bg-sherpa-blue hover:bg-sherpa-blue-600 text-white px-8 py-3 rounded-lg font-semibold transition">
                Download Invoice
            </a>
            <a href="{{ route('bookings.my-bookings') }}" class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white px-8 py-3 rounded-lg font-semibold transition">
                View My Bookings
            </a>
        </div>

        <p class="text-sm text-gray-600 dark:text-gray-400 mt-8">
            A confirmation email has been sent to {{ $booking->user->email }}
        </p>
    </div>
</div>
@endsection
