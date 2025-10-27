<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'tour', 'booking']);

        if ($request->filled('status')) {
            $isApproved = $request->status === 'approved';
            $query->where('is_approved', $isApproved);
        }

        $reviews = $query->latest()->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => true]);

        // Update tour rating
        $review->tour->updateRating();

        return back()->with('success', 'Review approved successfully.');
    }

    public function reject($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => false]);

        // Update tour rating
        $review->tour->updateRating();

        return back()->with('success', 'Review rejected successfully.');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $tour = $review->tour;
        $review->delete();

        // Update tour rating
        $tour->updateRating();

        return back()->with('success', 'Review deleted successfully.');
    }
}
