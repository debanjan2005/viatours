@extends('layouts.app')

@section('title', 'Login - Viatours')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Welcome Back</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Sign in to your account</p>
            </div>

            @if(session('status'))
                <div class="mb-4 bg-avocado-green-50 border-l-4 border-avocado-green text-avocado-green-900 p-4 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-sherpa-blue focus:ring-sherpa-blue">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Password</label>
                    <input id="password" name="password" type="password" required
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-sherpa-blue focus:ring-sherpa-blue">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="rounded border-gray-300 text-sherpa-blue focus:ring-sherpa-blue">
                        <label for="remember" class="ml-2 text-sm text-gray-600 dark:text-gray-400">Remember me</label>
                    </div>

                    <a href="{{ route('password.request') }}" class="text-sm text-sherpa-blue dark:text-summer-blue hover:underline">
                        Forgot password?
                    </a>
                </div>

                <button type="submit" class="w-full bg-sherpa-blue hover:bg-sherpa-blue-600 text-white py-3 rounded-lg font-semibold transition">
                    Sign In
                </button>

                <p class="text-center text-sm text-gray-600 dark:text-gray-400">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-sherpa-blue dark:text-summer-blue hover:underline font-semibold">Sign up</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
