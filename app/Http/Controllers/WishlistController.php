<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $wishlists = auth()->user()->wishlists()->with('tour')->get();
        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
        ]);

        $wishlist = Wishlist::where('user_id', auth()->id())
            ->where('tour_id', $request->tour_id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['success' => true, 'action' => 'removed']);
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'tour_id' => $request->tour_id,
            ]);
            return response()->json(['success' => true, 'action' => 'added']);
        }
    }
}
