@extends('layouts.admin')

@section('title', 'Manage Tours')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Manage Tours</h1>
    <a href="{{ route('admin.tours.create') }}" class="bg-sherpa-blue hover:bg-sherpa-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition">
        + Add New Tour
    </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tour</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Duration</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($tours as $tour)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($tour->images && count($tour->images) > 0)
                                    <img src="{{ asset('storage/' . $tour->images[0]) }}" alt="{{ $tour->title }}" class="w-16 h-16 rounded-lg object-cover mr-4">
                                @else
                                    <div class="w-16 h-16 rounded-lg bg-gradient-to-br from-sherpa-blue to-summer-blue mr-4"></div>
                                @endif
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $tour->title }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $tour->location }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $tour->category->name }}</td>
                        <td class="px-6 py-4 text-gray-900 dark:text-white">${{ number_format($tour->price_per_person, 2) }}</td>
                        <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $tour->duration_days }} days</td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('admin.tours.toggle-status', $tour->id) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1 rounded-full text-sm font-semibold {{ $tour->is_active ? 'bg-avocado-green-100 text-avocado-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $tour->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('tours.show', $tour->slug) }}" target="_blank" class="text-sherpa-blue hover:text-sherpa-blue-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('admin.tours.edit', $tour->id) }}" class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.tours.destroy', $tour->id) }}" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            No tours found. <a href="{{ route('admin.tours.create') }}" class="text-sherpa-blue hover:underline">Create your first tour</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tours->hasPages())
        <div class="px-6 py-4 border-t dark:border-gray-700">
            {{ $tours->links() }}
        </div>
    @endif
</div>
@endsection
