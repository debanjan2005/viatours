<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourManagementController extends Controller
{
    public function index()
    {
        $tours = Tour::with('category')->latest()->paginate(15);
        return view('admin.tours.index', compact('tours'));
    }

    public function create()
    {
        $categories = TourCategory::where('is_active', true)->get();
        return view('admin.tours.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:tour_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'itinerary' => 'nullable|string',
            'inclusions' => 'nullable|string',
            'exclusions' => 'nullable|string',
            'location' => 'required|string|max:255',
            'duration_days' => 'required|integer|min:1',
            'price_per_person' => 'required|numeric|min:0',
            'max_people' => 'required|integer|min:1',
            'difficulty_level' => 'nullable|string',
            'video_url' => 'nullable|url',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        
        // Handle image uploads
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('tours', 'public');
                $images[] = $path;
            }
            $validated['images'] = $images;
        }

        Tour::create($validated);

        return redirect()->route('admin.tours.index')->with('success', 'Tour created successfully.');
    }

    public function edit($id)
    {
        $tour = Tour::findOrFail($id);
        $categories = TourCategory::where('is_active', true)->get();
        return view('admin.tours.edit', compact('tour', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $tour = Tour::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:tour_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'itinerary' => 'nullable|string',
            'inclusions' => 'nullable|string',
            'exclusions' => 'nullable|string',
            'location' => 'required|string|max:255',
            'duration_days' => 'required|integer|min:1',
            'price_per_person' => 'required|numeric|min:0',
            'max_people' => 'required|integer|min:1',
            'difficulty_level' => 'nullable|string',
            'video_url' => 'nullable|url',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        // Handle image uploads
        if ($request->hasFile('images')) {
            $images = $tour->images ?? [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('tours', 'public');
                $images[] = $path;
            }
            $validated['images'] = $images;
        }

        $tour->update($validated);

        return redirect()->route('admin.tours.index')->with('success', 'Tour updated successfully.');
    }

    public function destroy($id)
    {
        $tour = Tour::findOrFail($id);
        $tour->delete();

        return redirect()->route('admin.tours.index')->with('success', 'Tour deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $tour = Tour::findOrFail($id);
        $tour->update(['is_active' => !$tour->is_active]);

        return back()->with('success', 'Tour status updated successfully.');
    }
}
