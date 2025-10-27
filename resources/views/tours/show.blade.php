@extends('layouts.app')

@section('title', $tour->title . ' - Viatours')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <ol class="flex items-center space-x-2 text-gray-600 dark:text-gray-400">
            <li><a href="{{ route('home') }}" class="hover:text-sherpa-blue">Home</a></li>
            <li>/</li>
            <li><a href="{{ route('tours.index') }}" class="hover:text-sherpa-blue">Tours</a></li>
            <li>/</li>
            <li class="text-gray-900 dark:text-white">{{ $tour->title }}</li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Image Gallery -->
            <div class="mb-8">
                @if($tour->images && count($tour->images) > 0)
                    <div class="rounded-xl overflow-hidden mb-4">
                        <img src="{{ asset('storage/' . $tour->images[0]) }}" alt="{{ $tour->title }}" class="w-full h-96 object-cover">
                    </div>
                    @if(count($tour->images) > 1)
                        <div class="grid grid-cols-4 gap-4">
                            @foreach(array_slice($tour->images, 1, 4) as $image)
                                <img src="{{ asset('storage/' . $image) }}" alt="{{ $tour->title }}" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-75 transition">
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="w-full h-96 bg-gradient-to-br from-sherpa-blue to-summer-blue rounded-xl"></div>
                @endif
            </div>

            <!-- Tour Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 mb-8">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-avocado-green text-white px-4 py-1 rounded-full text-sm font-semibold">
                        {{ $tour->category->name }}
                    </span>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-yellow-400 fill-current" viewBox="0 0 24 24">
                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                        </svg>
                        <span class="ml-2 text-lg font-semibold text-gray-900 dark:text-white">{{ number_format($tour->rating, 1) }}</span>
                        <span class="ml-1 text-gray-500 dark:text-gray-400">({{ $tour->total_reviews }} reviews)</span>
                    </div>
                </div>

                <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">{{ $tour->title }}</h1>

                <div class="flex flex-wrap gap-6 text-gray-600 dark:text-gray-300 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-sherpa-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $tour->location }}
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-sherpa-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $tour->duration_days }} Days
                    </div>
                    @if($tour->difficulty_level)
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-sherpa-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            {{ $tour->difficulty_level }}
                        </div>
                    @endif
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-sherpa-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Max {{ $tour->max_people }} People
                    </div>
                </div>

                <div class="prose dark:prose-invert max-w-none">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Overview</h2>
                    <p class="text-gray-600 dark:text-gray-300">{{ $tour->description }}</p>
                </div>
            </div>

            <!-- Itinerary -->
            @if($tour->itinerary)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Itinerary</h2>
                    <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300">
                        {!! nl2br(e($tour->itinerary)) !!}
                    </div>
                </div>
            @endif

            <!-- Inclusions & Exclusions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @if($tour->inclusions)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-avocado-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            What's Included
                        </h3>
                        <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                            @foreach(explode("\n", $tour->inclusions) as $inclusion)
                                @if(trim($inclusion))
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 mr-2 text-avocado-green flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        {{ $inclusion }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($tour->exclusions)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            What's Not Included
                        </h3>
                        <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                            @foreach(explode("\n", $tour->exclusions) as $exclusion)
                                @if(trim($exclusion))
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 mr-2 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        {{ $exclusion }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Reviews -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Customer Reviews</h2>
                
                @if($tour->reviews->count() > 0)
                    <div class="space-y-6">
                        @foreach($tour->reviews as $review)
                            <div class="border-b dark:border-gray-700 pb-6 last:border-b-0">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-sherpa-blue text-white rounded-full flex items-center justify-center font-bold mr-3">
                                            {{ substr($review->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900 dark:text-white">{{ $review->user->name }}</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $review->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} fill-current" viewBox="0 0 24 24">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-gray-600 dark:text-gray-300">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 text-center py-8">No reviews yet. Be the first to review this tour!</p>
                @endif
            </div>
        </div>

        <!-- Booking Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 sticky top-20">
                <div class="text-center mb-6">
                    <p class="text-gray-600 dark:text-gray-300 mb-2">From</p>
                    <p class="text-4xl font-bold text-sherpa-blue dark:text-summer-blue">${{ number_format($tour->price_per_person, 2) }}</p>
                    <p class="text-gray-500 dark:text-gray-400">per person</p>
                </div>

                <!-- Available Dates -->
                @if($tour->dates->where('is_available', true)->count() > 0)
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Select Date</label>
                        <select id="tour-date" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Choose a date</option>
                            @foreach($tour->dates->where('is_available', true) as $date)
                                @if($date->getRemainingSlots() > 0)
                                    <option value="{{ $date->id }}" data-slots="{{ $date->getRemainingSlots() }}">
                                        {{ $date->start_date->format('M d, Y') }} - {{ $date->end_date->format('M d, Y') }}
                                        ({{ $date->getRemainingSlots() }} slots left)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    @auth
                        <a href="#" onclick="bookTour()" class="block w-full bg-dark-salmon hover:bg-dark-salmon-600 text-white text-center py-3 rounded-lg font-semibold transition mb-3">
                            Book Now
                        </a>
                        <button onclick="toggleWishlist()" class="w-full border-2 border-sherpa-blue text-sherpa-blue dark:border-summer-blue dark:text-summer-blue hover:bg-sherpa-blue hover:text-white dark:hover:bg-summer-blue dark:hover:text-gray-900 py-3 rounded-lg font-semibold transition flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            {{ $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="block w-full bg-dark-salmon hover:bg-dark-salmon-600 text-white text-center py-3 rounded-lg font-semibold transition mb-3">
                            Login to Book
                        </a>
                    @endauth
                @else
                    <div class="bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4 text-center">
                        <p class="text-yellow-800 dark:text-yellow-200 font-semibold">No dates available</p>
                        <p class="text-sm text-yellow-600 dark:text-yellow-300 mt-1">Check back later for new dates</p>
                    </div>
                @endif

                <!-- Contact Support -->
                <div class="mt-6 pt-6 border-t dark:border-gray-700">
                    <p class="text-sm text-gray-600 dark:text-gray-300 text-center mb-3">Need help?</p>
                    <a href="{{ route('support.create') }}" class="block text-center text-sherpa-blue dark:text-summer-blue hover:underline">
                        Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Tours -->
    @if($relatedTours->count() > 0)
        <div class="mt-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Similar Tours</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedTours as $relatedTour)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                        <div class="relative h-48">
                            @if($relatedTour->images && count($relatedTour->images) > 0)
                                <img src="{{ asset('storage/' . $relatedTour->images[0]) }}" alt="{{ $relatedTour->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-sherpa-blue to-summer-blue"></div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-gray-900 dark:text-white mb-2">{{ Str::limit($relatedTour->title, 40) }}</h3>
                            <div class="flex items-center justify-between">
                                <span class="text-xl font-bold text-sherpa-blue dark:text-summer-blue">${{ number_format($relatedTour->price_per_person, 2) }}</span>
                                <a href="{{ route('tours.show', $relatedTour->slug) }}" class="text-sherpa-blue dark:text-summer-blue hover:underline">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

@auth
<script>
function bookTour() {
    const dateSelect = document.getElementById('tour-date');
    const dateId = dateSelect.value;
    
    if (!dateId) {
        alert('Please select a date first');
        return;
    }
    
    window.location.href = "{{ route('bookings.create', $tour->id) }}?date_id=" + dateId;
}

function toggleWishlist() {
    fetch("{{ route('wishlist.toggle') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            tour_id: {{ $tour->id }}
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endauth
@endsection
