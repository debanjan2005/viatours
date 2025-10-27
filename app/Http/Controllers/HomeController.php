<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\Review;
use App\Models\Faq;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredTours = Tour::where('is_active', true)
            ->where('is_featured', true)
            ->with('category')
            ->latest()
            ->take(6)
            ->get();

        $popularTours = Tour::where('is_active', true)
            ->orderBy('views', 'desc')
            ->orderBy('rating', 'desc')
            ->with('category')
            ->take(8)
            ->get();

        $categories = TourCategory::where('is_active', true)
            ->withCount('tours')
            ->get();

        $testimonials = Review::where('is_approved', true)
            ->where('rating', '>=', 4)
            ->with(['user', 'tour'])
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('featuredTours', 'popularTours', 'categories', 'testimonials'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function faq()
    {
        $faqs = Faq::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->groupBy('category');

        return view('faq', compact('faqs'));
    }
}
