@extends('layouts.app')

@section('title', 'Forgot Password - Viatours')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Forgot Password?</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Enter your email to reset your password</p>
            </div>

            @if(session('status'))
                <div class="mb-4 bg-avocado-green-50 border-l-4 border-avocado-green text-avocado-green-900 p-4 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-sherpa-blue focus:ring-sherpa-blue">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-sherpa-blue hover:bg-sherpa-blue-600 text-white py-3 rounded-lg font-semibold transition">
                    Send Reset Link
                </button>

                <p class="text-center text-sm text-gray-600 dark:text-gray-400">
                    <a href="{{ route('login') }}" class="text-sherpa-blue dark:text-summer-blue hover:underline font-semibold">Back to login</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
