<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Get or create current cart for guest or user.
     */
    protected function getCart()
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        return Cart::firstOrCreate(['session_id' => session()->getId()]);
    }

    /**
     * Display cart items.
     */
    public function index()
    {
        $cart = $this->getCart();
        $cart->load('items.product.primaryImage', 'items.size');

        return view('cart.index', compact('cart'));
    }

    /**
     * Add item to cart.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_size_id' => 'required|exists:product_sizes,id',
            'product_color_id' => 'nullable|exists:product_colors,id',
            'quantity' => 'required|integer|min:1',
        ], [
            'product_size_id.required' => 'Please select a size or dimension before adding to cart.',
            'product_color_id.required' => 'Please select a color palette before adding to cart.',
        ]);

        $cart = $this->getCart();
        
        $item = $cart->items()->where('product_id', $request->product_id)
            ->where('product_size_id', $request->product_size_id)
            ->where('product_color_id', $request->product_color_id)
            ->first();

        if ($item) {
            $item->increment('quantity', $request->quantity);
        } else {
            $cart->items()->create($request->only('product_id', 'product_size_id', 'product_color_id', 'quantity'));
        }

        return back()->with('success', 'Product added to cart!');
    }

    /**
     * Update item quantity.
     */
    public function update(Request $request, CartItem $item)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        // Check stock
        if ($item->size->stock < $request->quantity) {
            return back()->with('error', 'Requested quantity not available in stock.');
        }

        $item->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated.');
    }

    /**
     * Remove item from cart.
     */
    public function destroy(CartItem $item)
    {
        $item->delete();
        return back()->with('success', 'Item removed from cart.');
    }
}
