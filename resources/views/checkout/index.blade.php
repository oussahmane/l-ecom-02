@extends('layouts.store')

@section('content')
<div class="py-20 bg-[#f9f9f9] min-h-screen">
    <div class="max-w-[1240px] mx-auto px-6">
        
        <!-- Checkout Header -->
        <div class="mb-20">
            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-300 mb-4 block text-center">Fulfillment</span>
            <h1 class="text-5xl font-black uppercase tracking-tighter text-black font-display text-center">Checkout</h1>
        </div>

        @if(session('error'))
            <div class="max-w-4xl mx-auto p-6 mb-12 text-xs font-black uppercase tracking-widest text-red-600 border border-red-200 bg-white" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="flex flex-col lg:flex-row gap-20">
                <!-- Delivery Forms: Boxed -->
                <div class="flex-1 space-y-12">
                    <section class="bg-white border border-zinc-200 p-12 space-y-12">
                        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-zinc-300 border-b border-zinc-100 pb-4">01. Identity Details</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="space-y-4 md:col-span-1">
                                <label class="text-[11px] font-black uppercase tracking-widest text-[#333333]">Nom Complet</label>
                                <input type="text" name="full_name" value="{{ old('full_name', Auth::user()?->name) }}" required class="w-full">
                                @error('full_name') <p class="text-red-600 text-[10px] font-bold mt-2">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-4 md:col-span-1">
                                <label class="text-[11px] font-black uppercase tracking-widest text-[#333333]">Téléphone</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="e.g. 0555..." required class="w-full font-black text-lg text-black">
                                @error('phone') <p class="text-red-600 text-[10px] font-bold mt-2">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>

                    <section class="bg-white border border-zinc-200 p-12 space-y-12">
                        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-zinc-300 border-b border-zinc-100 pb-4">02. Shipping Location</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="space-y-4">
                                <label class="text-[11px] font-black uppercase tracking-widest text-[#333333]">Wilaya</label>
                                <input type="text" name="city" value="{{ old('city') }}" placeholder="e.g. Alger" required class="w-full">
                                @error('city') <p class="text-red-600 text-[10px] font-bold mt-2">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-4">
                                <label class="text-[11px] font-black uppercase tracking-widest text-[#333333]">Baladiya</label>
                                <input type="text" name="baladiya" value="{{ old('baladiya') }}" placeholder="e.g. Bab Ezzouar" required class="w-full">
                                @error('baladiya') <p class="text-red-600 text-[10px] font-bold mt-2">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-4 md:col-span-2">
                                <label class="text-[11px] font-black uppercase tracking-widest text-[#333333]">Adresse (Optionnel)</label>
                                <input type="text" name="address" value="{{ old('address') }}" placeholder="Street address or distinct location..." class="w-full">
                                @error('address') <p class="text-red-600 text-[10px] font-bold mt-2">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Receipt Summary: Sticky White Box -->
                <div class="w-full lg:w-[420px]">
                    <div class="bg-white border border-zinc-200 p-12 sticky top-32">
                        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-zinc-300 border-b border-zinc-100 pb-4 mb-10 font-display">Receipt</h2>
                        
                        <div class="space-y-8 mb-12 max-h-[30vh] overflow-y-auto pr-2 custom-scrollbar">
                            @foreach($cart->items as $item)
                                <div class="flex items-center gap-6">
                                    <div class="product-box">
                                        <div class="w-12 h-16 bg-zinc-50 flex-shrink-0">
                                            <img src="{{ $item->product->image_url }}" class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-[10px] font-black uppercase tracking-tight truncate text-black">{{ $item->product->name }}</h4>
                                        <p class="text-[9px] text-zinc-400 uppercase tracking-widest">Qty: {{ $item->quantity }} &middot; @if($item->size) {{ $item->size->size }}@endif</p>
                                    </div>
                                    <span class="text-[11px] font-black text-black">{{ number_format(($item->product->sale_price ?? $item->product->price) * $item->quantity, 0) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-6 pt-10 border-t border-zinc-100 mb-10 text-[11px] font-black uppercase tracking-widest">
                            <div class="flex justify-between items-center text-zinc-400">
                                <span>Archive Subtotal</span>
                                <span>
                                    @php
                                        $subtotal = $cart->items->sum(function($item) {
                                            return ($item->product->sale_price ?? $item->product->price) * $item->quantity;
                                        });
                                    @endphp
                                    {{ number_format($subtotal, 0) }} DZD
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-emerald-600">
                                <span>Domestic Shipping</span>
                                <span>Free</span>
                            </div>
                            <div class="flex justify-between items-center pt-8 border-t border-zinc-200 mt-6">
                                <span class="text-sm font-black text-black">Total Due</span>
                                <span class="text-3xl font-black text-black">{{ number_format($subtotal, 0) }} DZD</span>
                            </div>
                        </div>

                        <!-- Method Info -->
                        <div class="bg-zinc-50 border border-zinc-100 p-8 mb-10 space-y-4">
                             <h4 class="text-[10px] font-black uppercase tracking-widest text-zinc-300">Strategy</h4>
                             <p class="text-xs font-black uppercase text-black">Cash on Delivery (COD)</p>
                             <p class="text-[10px] text-zinc-400 leading-relaxed font-semibold italic">Settlement upon physical inspection at the point of delivery.</p>
                        </div>

                        <button type="submit" class="block w-full btn-primary py-6">Confirm Selection</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
