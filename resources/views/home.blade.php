@extends('layouts.store')

@section('content')

<!-- Hero Section: Premium Minimalism -->
<section class="relative overflow-hidden bg-white">
    <div class="max-w-[1440px] mx-auto flex flex-col lg:flex-row items-center min-h-[85vh] px-6 lg:px-12">
        <div class="w-full lg:w-1/2 pt-32 pb-20 lg:py-0 lg:pr-24 space-y-12 z-10">
            <div class="space-y-4">
                <span class="text-[10px] font-black uppercase tracking-[0.5em] text-zinc-400 block reveal-text">Spring Summer 2026</span>
                <h1 class="text-6xl md:text-8xl lg:text-9xl font-black uppercase tracking-tighter leading-[0.85] text-black italic">
                    Pure<br><span class="text-gradient">Style.</span>
                </h1>
            </div>
            <p class="text-zinc-500 text-lg md:text-xl max-w-lg leading-relaxed font-medium">
                High-quality minimalist collections designed for the discerning individual in Algeria. Discover the essence of modern wardrobe essentials.
            </p>
            <div class="flex flex-wrap gap-6 pt-4">
                <a href="{{ route('shop.index') }}" class="btn-primary shadow-2xl">Explore Collection</a>
                <a href="{{ route('shop.index', ['category' => 'new-arrivals']) }}" class="btn-outline">New Arrivals</a>
            </div>
        </div>
        
        <div class="w-full lg:w-1/2 aspect-square lg:aspect-auto lg:h-[85vh] bg-zinc-100 relative group overflow-hidden">
            <img src="{{ asset('storage/products/premium_jacket.png') }}" alt="Hero Collection" class="w-full h-full object-cover transition-transform duration-[2000ms] group-hover:scale-105">
            <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors duration-700"></div>
            
            <!-- Floating Detail Card -->
            <div class="absolute bottom-12 left-12 glass-light p-6 max-w-xs hidden md:block transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-700">
                <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Editor's Choice</p>
                <h4 class="text-sm font-black uppercase mb-4">Premium Wool Overshirt</h4>
                <a href="{{ route('shop.index') }}" class="text-[9px] font-black uppercase tracking-widest border-b border-black pb-1">Shop The Look</a>
            </div>
        </div>
    </div>
</section>

<!-- Values / Trust: Clean Architectural Layout -->
<section class="bg-zinc-50 py-24 border-y border-zinc-100">
    <div class="max-container">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-16 lg:gap-32">
            @foreach([
                ['title' => 'Cash on Delivery', 'desc' => 'Secure payment upon arrival at your doorstep across Algeria.', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                ['title' => 'Nationwide Shipping', 'desc' => 'Swift delivery to all 58 Wilayas with premium tracking.', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                ['title' => 'Quality Verified', 'desc' => 'Every piece is manually inspected for absolute excellence.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z']
            ] as $v)
            <div class="flex flex-col items-center text-center space-y-6">
                <div class="w-12 h-12 flex items-center justify-center text-black">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.25" d="{{ $v['icon'] }}"></path></svg>
                </div>
                <div class="space-y-3">
                    <h3 class="text-[11px] font-black uppercase tracking-[0.3em]">{{ $v['title'] }}</h3>
                    <p class="text-xs text-zinc-500 leading-relaxed max-w-[200px] mx-auto font-medium">{{ $v['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products Section: Fixed Grid & Partial -->
<section class="section-padding bg-white">
    <div class="max-container">
        <div class="flex flex-col md:flex-row justify-between items-end mb-24 gap-8">
            <div class="space-y-4">
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-400 block">The Curation</span>
                <h2 class="text-5xl font-black uppercase tracking-tight text-black italic leading-none">Featured<br><span class="text-gradient">Pieces.</span></h2>
            </div>
            <a href="{{ route('shop.index') }}" class="group flex items-center gap-4 text-[11px] font-black uppercase tracking-widest text-black mb-2">
                View All Essentials
                <span class="w-8 h-px bg-black group-hover:w-12 transition-all duration-500"></span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-16">
            @forelse($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <div class="col-span-full py-32 text-center bg-zinc-50 border border-zinc-100">
                    <p class="text-zinc-400 uppercase font-black tracking-widest text-[10px]">New collection arriving soon</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Promotional Categories: Visual Impact -->
<section class="section-padding bg-black text-white">
    <div class="max-container">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Collection One -->
            <div class="group relative aspect-[16/9] lg:aspect-auto h-[60vh] overflow-hidden">
                @php $coll = $categories->firstWhere('slug', 'outerwear') ?? $categories->first(); @endphp
                <img src="{{ $coll?->image_url }}" class="w-full h-full object-cover grayscale opacity-50 group-hover:opacity-80 group-hover:scale-110 transition duration-[2s]">
                <div class="absolute inset-0 flex flex-col justify-end p-12 lg:p-20 bg-gradient-to-t from-black/80 to-transparent">
                    <div class="space-y-6">
                        <span class="text-[10px] font-black uppercase tracking-[0.5em] text-white/60">Seasonal Range</span>
                        <h3 class="text-4xl md:text-5xl font-black uppercase italic leading-none">Inner<br>Circle.</h3>
                        <a href="{{ route('shop.index') }}" class="btn-outline !border-white !text-white hover:!bg-white hover:!text-black mt-4">Discover Now</a>
                    </div>
                </div>
            </div>

            <!-- Collection Two -->
            <div class="group relative aspect-[16/9] lg:aspect-auto h-[60vh] overflow-hidden mt-0 lg:mt-24">
                @php $arr = $categories->firstWhere('slug', 'footwear') ?? $categories->skip(1)->first(); @endphp
                <img src="{{ $arr?->image_url }}" class="w-full h-full object-cover grayscale opacity-50 group-hover:opacity-80 group-hover:scale-110 transition duration-[2s]">
                <div class="absolute inset-0 flex flex-col justify-end p-12 lg:p-20 bg-gradient-to-t from-black/80 to-transparent">
                    <div class="space-y-6">
                        <span class="text-[10px] font-black uppercase tracking-[0.5em] text-white/60">Limited Release</span>
                        <h3 class="text-4xl md:text-5xl font-black uppercase italic leading-none">New<br>Arrivals.</h3>
                        <a href="{{ route('shop.index', ['category' => 'new-arrivals']) }}" class="btn-outline !border-white !text-white hover:!bg-white hover:!text-black mt-4">Shop Latest</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
