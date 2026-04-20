<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Get the base query for the current user's favorites.
     */
    protected function getFavoritesQuery()
    {
        if (Auth::check()) {
            return Favorite::where('user_id', Auth::id());
        }
        
        // Ensure guest session is initialized so the ID is persistent
        if (!session()->has('wishlist_init')) {
            session()->put('wishlist_init', true);
        }
        
        return Favorite::where('session_id', session()->getId());
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $favorites = $this->getFavoritesQuery()->with('product', 'product.primaryImage')->get();
        return view('favorites.index', compact('favorites'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $query = $this->getFavoritesQuery()->where('product_id', $request->product_id);

        if ($query->exists()) {
            return back()->with('success', 'Product is already in your wishlist.');
        }

        if (Auth::check()) {
            Favorite::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id
            ]);
        } else {
            Favorite::create([
                'session_id' => session()->getId(),
                'product_id' => $request->product_id
            ]);
        }

        return back()->with('success', 'Product added to wishlist!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Favorite $favorite)
    {
        // Simple security check
        if (Auth::check() && $favorite->user_id !== Auth::id()) {
            abort(403);
        }
        if (!Auth::check() && $favorite->session_id !== session()->getId()) {
            abort(403);
        }

        $favorite->delete();

        return back()->with('success', 'Product removed from wishlist.');
    }
}
