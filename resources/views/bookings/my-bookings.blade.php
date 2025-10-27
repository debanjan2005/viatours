@extends('layouts.app')

@section('title', 'My Bookings - Viatours')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">My Bookings</h1>

    @if($bookings->count() > 0)
        <div class="space-y-6">
            @foreach($bookings as $booking)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                    <div class="md:flex">
                        <!-- Tour Image -->
                        <div class="md:w-1/4">
                            @if($booking->tour->images && count($booking->tour->images) > 0)
                                <img src="{{ asset('storage/' . $booking->tour->images[0]) }}" alt="{{ $booking->tour->title }}" class="w-full h-48 md:h-full object-cover">
                            @else
                                <div class="w-full h-48 md:h-full bg-gradient-to-br from-sherpa-blue to-summer-blue"></div>
                            @endif
                        </div>

                        <!-- Booking Details -->
                        <div class="md:w-3/4 p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $booking->tour->title }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Booking ID: {{ $booking->booking_id }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    {{ $booking->status === 'confirmed' ? 'bg-avocado-green-100 text-avocado-green-800' : '' }}
                                    {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Start Date</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->tourDate->start_date->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Travelers</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->number_of_travelers }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Amount</p>
                                    <p class="font-semibold text-sherpa-blue dark:text-summer-blue">${{ number_format($booking->final_amount, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Payment</p>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ ucfirst($booking->payment_status) }}</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('bookings.show', $booking->id) }}" class="bg-sherpa-blue hover:bg-sherpa-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                                    View Details
                                </a>
                                @if($booking->payment_status === 'paid')
                                    <a href="{{ route('bookings.invoice', $booking->id) }}" class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                                        Download Invoice
                                    </a>
                                @endif
                                @if($booking->status === 'confirmed' || $booking->status === 'pending')
                                    <form method="POST" action="{{ route('bookings.cancel', $booking->id) }}" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                        @csrf
                                        <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-800 px-4 py-2 rounded-lg text-sm font-semibold transition">
                                            Cancel Booking
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $bookings->links() }}
        </div>
    @else
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-12 text-center">
            <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">No bookings yet</h3>
            <p class="text-gray-600 dark:text-gray-300 mb-6">Start exploring our amazing tours!</p>
            <a href="{{ route('tours.index') }}" class="inline-block bg-sherpa-blue hover:bg-sherpa-blue-600 text-white px-8 py-3 rounded-lg font-semibold transition">
                Browse Tours
            </a>
        </div>
    @endif
</div>
@endsection
