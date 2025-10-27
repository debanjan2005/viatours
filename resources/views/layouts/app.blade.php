<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Viatours - Explore the World')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">
    <!-- Navigation -->
    <nav class="bg-white dark:bg-gray-800 shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <svg class="w-8 h-8 text-sherpa-blue" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                        <span class="text-2xl font-bold text-sherpa-blue dark:text-summer-blue">Viatours</span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 dark:text-gray-300 hover:text-sherpa-blue dark:hover:text-summer-blue transition">Home</a>
                    <a href="{{ route('tours.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-sherpa-blue dark:hover:text-summer-blue transition">Tours</a>
                    <a href="{{ route('about') }}" class="text-gray-700 dark:text-gray-300 hover:text-sherpa-blue dark:hover:text-summer-blue transition">About</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 dark:text-gray-300 hover:text-sherpa-blue dark:hover:text-summer-blue transition">Contact</a>
                    
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 dark:text-gray-300 hover:text-sherpa-blue dark:hover:text-summer-blue transition">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg py-2">
                                <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Profile</a>
                                <a href="{{ route('bookings.my-bookings') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">My Bookings</a>
                                <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Wishlist</a>
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Admin Dashboard</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-sherpa-blue dark:hover:text-summer-blue transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-sherpa-blue hover:bg-sherpa-blue-700 text-white px-4 py-2 rounded-lg transition">Sign Up</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 dark:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" class="md:hidden bg-white dark:bg-gray-800 border-t dark:border-gray-700">
            <div class="px-4 py-2 space-y-2">
                <a href="{{ route('home') }}" class="block py-2 text-gray-700 dark:text-gray-300">Home</a>
                <a href="{{ route('tours.index') }}" class="block py-2 text-gray-700 dark:text-gray-300">Tours</a>
                <a href="{{ route('about') }}" class="block py-2 text-gray-700 dark:text-gray-300">About</a>
                <a href="{{ route('contact') }}" class="block py-2 text-gray-700 dark:text-gray-300">Contact</a>
                @auth
                    <a href="{{ route('profile.index') }}" class="block py-2 text-gray-700 dark:text-gray-300">Profile</a>
                    <a href="{{ route('bookings.my-bookings') }}" class="block py-2 text-gray-700 dark:text-gray-300">My Bookings</a>
                    <a href="{{ route('wishlist.index') }}" class="block py-2 text-gray-700 dark:text-gray-300">Wishlist</a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 text-gray-700 dark:text-gray-300">Admin Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left py-2 text-gray-700 dark:text-gray-300">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 text-gray-700 dark:text-gray-300">Login</a>
                    <a href="{{ route('register') }}" class="block py-2 text-gray-700 dark:text-gray-300">Sign Up</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-avocado-green-50 border-l-4 border-avocado-green text-avocado-green-900 p-4 rounded" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-red-50 border-l-4 border-red-500 text-red-900 p-4 rounded" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-sherpa-blue text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-xl font-bold mb-4">Viatours</h3>
                    <p class="text-summer-blue-200">Your trusted partner for unforgettable travel experiences around the world.</p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('tours.index') }}" class="text-summer-blue-200 hover:text-white transition">Browse Tours</a></li>
                        <li><a href="{{ route('about') }}" class="text-summer-blue-200 hover:text-white transition">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="text-summer-blue-200 hover:text-white transition">Contact</a></li>
                        <li><a href="{{ route('faq') }}" class="text-summer-blue-200 hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('support.create') }}" class="text-summer-blue-200 hover:text-white transition">Help Center</a></li>
                        <li><a href="#" class="text-summer-blue-200 hover:text-white transition">Terms & Conditions</a></li>
                        <li><a href="#" class="text-summer-blue-200 hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="#" class="text-summer-blue-200 hover:text-white transition">Cancellation Policy</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Us</h4>
                    <ul class="space-y-2 text-summer-blue-200">
                        <li>Email: info@viatours.com</li>
                        <li>Phone: +1 (555) 123-4567</li>
                        <li>Address: 123 Travel St, City</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-sherpa-blue-400 mt-8 pt-8 text-center text-summer-blue-200">
                <p>&copy; {{ date('Y') }} Viatours. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="//unpkg.com/alpinejs" defer></script>
    @stack('scripts')
</body>
</html>
