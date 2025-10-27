@extends('layouts.app')

@section('title', 'Browse Tours - Viatours')

@section('content')
<div class="bg-sherpa-blue text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold mb-4">Explore Our Tours</h1>
        <p class="text-xl text-summer-blue-200">Find your perfect adventure from our curated collection</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Filters Sidebar -->
        <aside class="lg:w-1/4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 sticky top-20">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Filters</h3>
                
                <form action="{{ route('tours.index') }}" method="GET">
                    <!-- Search -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Destination, keyword..." class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>

                    <!-- Category -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Category</label>
                        <select name="category" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Price Range</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>

                    <!-- Duration -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Duration (days)</label>
                        <input type="number" name="duration" value="{{ request('duration') }}" placeholder="Number of days" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>

                    <!-- Difficulty -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Difficulty</label>
                        <select name="difficulty" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">All Levels</option>
                            <option value="Easy" {{ request('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                            <option value="Moderate" {{ request('difficulty') == 'Moderate' ? 'selected' : '' }}>Moderate</option>
                            <option value="Challenging" {{ request('difficulty') == 'Challenging' ? 'selected' : '' }}>Challenging</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-avocado-green hover:bg-avocado-green-600 text-white py-2 rounded-lg font-semibold transition">
                        Apply Filters
                    </button>
                    <a href="{{ route('tours.index') }}" class="block text-center mt-2 text-gray-600 dark:text-gray-400 hover:text-sherpa-blue dark:hover:text-summer-blue">
                        Clear Filters
                    </a>
                </form>
            </div>
        </aside>

        <!-- Tours Grid -->
        <main class="lg:w-3/4">
            <!-- Sort Options -->
            <div class="flex justify-between items-center mb-6">
                <p class="text-gray-600 dark:text-gray-300">
                    Showing {{ $tours->firstItem() ?? 0 }} - {{ $tours->lastItem() ?? 0 }} of {{ $tours->total() }} tours
                </p>
                <form action="{{ route('tours.index') }}" method="GET" class="flex items-center gap-2">
                    @foreach(request()->except('sort') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <label class="text-sm text-gray-600 dark:text-gray-300">Sort by:</label>
                    <select name="sort" onchange="this.form.submit()" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>

            <!-- Tours List -->
            @if($tours->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($tours as $tour)
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative h-48">
                                @if($tour->images && count($tour->images) > 0)
                                    <img src="{{ asset('storage/' . $tour->images[0]) }}" alt="{{ $tour->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-sherpa-blue to-summer-blue"></div>
                                @endif
                                @if($tour->is_featured)
                                    <div class="absolute top-4 right-4 bg-dark-salmon text-white px-3 py-1 rounded-full text-sm font-semibold">
                                        Featured
                                    </div>
                                @endif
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
                                <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-4">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $tour->duration_days }} days
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-2xl font-bold text-sherpa-blue dark:text-summer-blue">${{ number_format($tour->price_per_person, 2) }}</span>
                                        <span class="text-gray-500 dark:text-gray-400 text-sm">/person</span>
                                    </div>
                                    <a href="{{ route('tours.show', $tour->slug) }}" class="bg-sherpa-blue hover:bg-sherpa-blue-600 text-white px-6 py-2 rounded-lg transition">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $tours->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">No tours found</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">Try adjusting your filters or search criteria</p>
                    <a href="{{ route('tours.index') }}" class="inline-block bg-sherpa-blue hover:bg-sherpa-blue-600 text-white px-6 py-3 rounded-lg transition">
                        Clear All Filters
                    </a>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
