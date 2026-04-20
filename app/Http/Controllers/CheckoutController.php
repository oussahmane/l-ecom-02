<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductSize;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Get the current cart.
     */
    protected function getCart()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())->first();
        }

        return Cart::where('session_id', session()->getId())->first();
    }

    /**
     * Display checkout form.
     */
    public function index()
    {
        $cart = $this->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cart->load('items.product', 'items.size');

        return view('checkout.index', compact('cart'));
    }

    /**
     * Process order placement.
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:100', // Wilaya
            'baladiya' => 'required|string|max:100',
            'address' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cart = $this->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        try {
            DB::beginTransaction();

            $totalAmount = $cart->items->sum(function ($item) {
                return ($item->product->sale_price ?? $item->product->price) * $item->quantity;
            });

            // Create Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'baladiya' => $request->baladiya,
                'postal_code' => $request->postal_code ?? '',
                'payment_method' => 'cod', // Cash on Delivery
                'payment_status' => 'pending',
                'notes' => $request->notes,
            ]);

            // Create Order Items and Decrease Stock
            foreach ($cart->items as $item) {
                // Double check stock before final placement
                $productSize = ProductSize::lockForUpdate()->find($item->product_size_id);
                
                if ($productSize->stock < $item->quantity) {
                    throw new \Exception("Stock for product {$item->product->name} (Size: {$productSize->size}) is no longer available.");
                }

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_size_id' => $item->product_size_id,
                    'product_color_id' => $item->product_color_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->sale_price ?? $item->product->price,
                ]);

                // Decrease stock
                $productSize->decrement('stock', $item->quantity);
            }

            // Clear Cart
            $cart->items()->delete();
            $cart->delete();

            DB::commit();

            return redirect()->route('checkout.success', $order->id)->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'There was an error processing your order: ' . $e->getMessage());
        }
    }

    /**
     * Display success page.
     */
    public function success(Order $order)
    {
        // Simple security: Only show to owner or if guest session matches (omitted for simplicity in this walkthrough)
        return view('checkout.success', compact('order'));
    }
}
