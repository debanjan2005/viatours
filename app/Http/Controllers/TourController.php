<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TourCategory;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index(Request $request)
    {
        $query = Tour::where('is_active', true)->with(['category', 'dates']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price_per_person', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price_per_person', '<=', $request->max_price);
        }

        // Duration filter
        if ($request->filled('duration')) {
            $query->where('duration_days', $request->duration);
        }

        // Difficulty filter
        if ($request->filled('difficulty')) {
            $query->where('difficulty_level', $request->difficulty);
        }

        // Sorting
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price_per_person', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price_per_person', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            default:
                $query->latest();
        }

        $tours = $query->paginate(12);
        $categories = TourCategory::where('is_active', true)->get();

        return view('tours.index', compact('tours', 'categories'));
    }

    public function show($slug)
    {
        $tour = Tour::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'dates', 'reviews' => function($q) {
                $q->where('is_approved', true)->with('user')->latest();
            }])
            ->firstOrFail();

        // Increment views
        $tour->increment('views');

        // Check if user has wishlisted
        $isWishlisted = false;
        if (auth()->check()) {
            $isWishlisted = auth()->user()->wishlists()->where('tour_id', $tour->id)->exists();
        }

        // Related tours
        $relatedTours = Tour::where('category_id', $tour->category_id)
            ->where('id', '!=', $tour->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('tours.show', compact('tour', 'isWishlisted', 'relatedTours'));
    }
}
