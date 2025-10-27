@extends('layouts.app')

@section('title', 'Viatours - Explore the World')

@section('content')
<!-- Hero Section -->
<section class="relative h-[600px] bg-gradient-to-r from-sherpa-blue to-sherpa-blue-600">
    <div class="absolute inset-0 bg-black opacity-30"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
        <div class="text-white max-w-2xl">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">Discover Your Next Adventure</h1>
            <p class="text-xl md:text-2xl mb-8 text-summer-blue-200">Explore breathtaking destinations and create unforgettable memories</p>
            <a href="{{ route('tours.index') }}" class="inline-block bg-dark-salmon hover:bg-dark-salmon-600 text-white px-8 py-4 rounded-lg text-lg font-semibold transition transform hover:scale-105">
                Explore Tours
            </a>
        </div>
    </div>
</section>

<!-- Search Bar -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6">
        <form action="{{ route('tours.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" placeholder="Where do you want to go?" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            <select name="category" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <input type="number" name="duration" placeholder="Duration (days)" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            <button type="submit" class="bg-avocado-green hover:bg-avocado-green-600 text-white rounded-lg font-semibold transition">
                Search Tours
            </button>
        </form>
    </div>
</section>

<!-- Featured Tours -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Featured Tours</h2>
        <p class="text-xl text-gray-600 dark:text-gray-300">Handpicked experiences just for you</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($featuredTours as $tour)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                <div class="relative h-48">
                    @if($tour->images && count($tour->images) > 0)
                        <img src="{{ asset('storage/' . $tour->images[0]) }}" alt="{{ $tour->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-sherpa-blue to-summer-blue"></div>
                    @endif
                    <div class="absolute top-4 right-4 bg-dark-salmon text-white px-3 py-1 rounded-full text-sm font-semibold">
                        Featured
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-avocado-green font-semibold">{{ $tour->category->name }}</span>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                            <span class="ml-1 text-gray-600 dark:text-gray-300">{{ number_format($tour->rating, 1) }}</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $tour->title }}</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2">{{ Str::limit($tour->description, 100) }}</p>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold text-sherpa-blue dark:text-summer-blue">${{ number_format($tour->price_per_person, 2) }}</span>
                            <span class="text-gray-500 dark:text-gray-400 text-sm">/person</span>
                        </div>
                        <a href="{{ route('tours.show', $tour->slug) }}" class="bg-sherpa-blue hover:bg-sherpa-blue-600 text-white px-6 py-2 rounded-lg transition">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-12">
        <a href="{{ route('tours.index') }}" class="inline-block bg-dark-salmon hover:bg-dark-salmon-600 text-white px-8 py-3 rounded-lg font-semibold transition">
            View All Tours
        </a>
    </div>
</section>

<!-- Why Choose Us -->
<section class="bg-gray-100 dark:bg-gray-800 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Why Choose Viatours?</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">We make your travel dreams come true</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white dark:bg-gray-700 p-8 rounded-xl shadow-lg text-center">
                <div class="w-16 h-16 bg-avocado-green-100 dark:bg-avocado-green-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-avocado-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Best Price Guarantee</h3>
                <p class="text-gray-600 dark:text-gray-300">We offer the most competitive prices for all our tours</p>
            </div>

            <div class="bg-white dark:bg-gray-700 p-8 rounded-xl shadow-lg text-center">
                <div class="w-16 h-16 bg-summer-blue-100 dark:bg-summer-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-summer-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">24/7 Support</h3>
                <p class="text-gray-600 dark:text-gray-300">Our team is always here to help you anytime</p>
            </div>

            <div class="bg-white dark:bg-gray-700 p-8 rounded-xl shadow-lg text-center">
                <div class="w-16 h-16 bg-dark-salmon-100 dark:bg-dark-salmon-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-dark-salmon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Trusted & Safe</h3>
                <p class="text-gray-600 dark:text-gray-300">Your safety is our top priority on every journey</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
@if($testimonials->count() > 0)
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">What Our Travelers Say</h2>
        <p class="text-xl text-gray-600 dark:text-gray-300">Real experiences from real travelers</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($testimonials->take(3) as $review)
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg">
                <div class="flex items-center mb-4">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} fill-current" viewBox="0 0 24 24">
                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                        </svg>
                    @endfor
                </div>
                <p class="text-gray-600 dark:text-gray-300 mb-4">"{{ $review->comment }}"</p>
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-sherpa-blue text-white rounded-full flex items-center justify-center font-bold">
                        {{ substr($review->user->name, 0, 1) }}
                    </div>
                    <div class="ml-3">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $review->user->name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $review->tour->title }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="bg-gradient-to-r from-sherpa-blue to-sherpa-blue-600 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-4">Ready to Start Your Adventure?</h2>
        <p class="text-xl text-summer-blue-200 mb-8">Join thousands of happy travelers exploring the world with Viatours</p>
        <a href="{{ route('tours.index') }}" class="inline-block bg-dark-salmon hover:bg-dark-salmon-600 text-white px-8 py-4 rounded-lg text-lg font-semibold transition transform hover:scale-105">
            Browse All Tours
        </a>
    </div>
</section>
@endsection
