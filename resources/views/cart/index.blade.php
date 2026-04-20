@extends('layouts.store')

@section('content')
<div class="py-20">
    <div class="max-w-[1240px] mx-auto px-6">
        
        <!-- Cart Header -->
        <div class="mb-20 border-b border-zinc-200 pb-10 flex flex-col md:flex-row justify-between items-end gap-10">
            <div>
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-400 mb-4 block">Shopping Bag</span>
                <h1 class="text-5xl font-black uppercase tracking-tighter text-black font-display text-balance">Review Cart</h1>
            </div>
            <a href="{{ route('shop.index') }}" class="text-[10px] font-black uppercase tracking-widest border-b-2 border-black pb-1 hover:text-zinc-500 transition">Continue Selecting</a>
        </div>

        @if($cart->items->isEmpty())
            <div class="py-40 text-center bg-white border border-zinc-100 space-y-10">
                <p class="text-zinc-400 font-black uppercase tracking-widest text-xs">Your bag is currently empty of essentials.</p>
                <a href="{{ route('shop.index') }}" class="btn-primary">Browse Shop</a>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-20">
                <!-- Cart Table / List -->
                <div class="flex-1 space-y-12">
                    @foreach($cart->items as $item)
                        <div class="flex flex-col sm:flex-row gap-12 pb-12 border-b border-zinc-100 last:border-0 relative">
                            <!-- Image Box -->
                            <div class="product-box">
                                <div class="w-32 h-44 bg-zinc-50">
                                    <img src="{{ $item->product->image_url }}" class="w-full h-full object-cover">
                                </div>
                            </div>

                            <!-- Item Info -->
                            <div class="flex-1 flex flex-col justify-between py-2">
                                <div>
                                    <div class="flex justify-between items-start mb-6">
                                        <h3 class="text-sm font-black uppercase tracking-tight text-black font-display">
                                            <a href="{{ route('shop.show', $item->product->slug) }}" class="hover:underline">{{ $item->product->name }}</a>
                                        </h3>
                                        <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-zinc-300 hover:text-black transition uppercase text-[10px] font-black tracking-widest">Discard</button>
                                        </form>
                                    </div>
                                    <div class="flex gap-10 text-[10px] font-black uppercase tracking-widest text-zinc-400">
                                        <span>@if($item->size) Size: {{ $item->size->size }} @endif</span>
                                        <span>SKU: {{ str_pad($item->product->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between mt-10">
                                    <div class="flex items-center border border-zinc-200 bg-white px-2 h-14">
                                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" {{ $item->quantity <= 1 ? 'disabled' : '' }} class="w-10 text-zinc-300 hover:text-black font-black">-</button>
                                            <input type="text" value="{{ $item->quantity }}" readonly class="w-10 text-center text-xs font-black border-none bg-transparent p-0">
                                            <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" class="w-10 text-zinc-300 hover:text-black font-black">+</button>
                                        </form>
                                    </div>
                                    <p class="text-[15px] font-black text-black">{{ number_format(($item->product->sale_price ?? $item->product->price) * $item->quantity, 0) }} DZD</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Bag Summary -->
                <div class="w-full lg:w-[420px]">
                    <div class="bg-white border border-zinc-200 p-12 space-y-12">
                        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-zinc-300 border-b border-zinc-100 pb-4 font-display">Bag Summary</h2>
                        
                        <div class="space-y-6 text-[11px] font-black uppercase tracking-widest">
                            <div class="flex justify-between items-center">
                                <span class="text-zinc-400">Subtotal ({{ $cart->items->sum('quantity') }})</span>
                                <span class="text-black">
                                    @php
                                        $subtotal = $cart->items->sum(function($item) {
                                            return ($item->product->sale_price ?? $item->product->price) * $item->quantity;
                                        });
                                    @endphp
                                    {{ number_format($subtotal, 0) }} DZD
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-emerald-600">
                                <span>Shipping (Algeria)</span>
                                <span>Free</span>
                            </div>
                            <div class="flex justify-between items-center pt-10 border-t border-zinc-200 mt-6">
                                <span class="text-sm text-black">Total Due</span>
                                <span class="text-3xl font-black text-black">{{ number_format($subtotal, 0) }} DZD</span>
                            </div>
                        </div>

                        <div class="space-y-6 pt-10">
                            <a href="{{ route('checkout.index') }}" class="block w-full btn-primary py-6">Secure Checkout</a>
                            <p class="text-[9px] text-center font-black uppercase tracking-widest text-zinc-400">Domestic Delivery &middot; COD Only</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
