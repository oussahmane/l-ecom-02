<header class="bg-white border-b border-zinc-200 sticky top-0 z-50">
    <div class="max-w-[1240px] mx-auto px-6 h-20 flex items-center justify-between gap-8">
        
        <!-- Logo: Left Anchor -->
        <div class="flex-shrink-0 min-w-[200px]">
            <a href="/" class="text-2xl font-black uppercase tracking-tighter text-black font-display leading-none hover:opacity-70 transition-opacity duration-300">
                StoreHub
            </a>
        </div>

        <!-- Menu: Perfectly Centered Fluidity -->
        <nav class="hidden md:flex flex-1 justify-center items-center gap-10">
            <a href="{{ route('shop.index') }}" class="text-[12px] font-black uppercase tracking-[0.25em] text-[#333333] hover:text-black hover:underline underline-offset-8 transition-all duration-300">Shop All</a>
            @foreach($navCategories->take(3) as $cat)
                <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="text-[12px] font-black uppercase tracking-[0.25em] text-[#333333] hover:text-black hover:underline underline-offset-8 transition-all duration-300">{{ $cat->name }}</a>
            @endforeach
        </nav>

        <!-- Rights: Search & Icons Plated -->
        <div class="hidden md:flex items-center gap-8 min-w-[320px] justify-end">
            <!-- Smooth Integrated Search -->
            <form action="{{ route('shop.index') }}" method="GET" class="relative group flex items-center h-10 w-56">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." 
                       class="w-full bg-zinc-50 border border-zinc-100 py-2.5 pl-10 pr-4 text-[11px] font-bold uppercase tracking-widest focus:bg-white focus:border-black transition-all duration-500 ease-in-out outline-none h-full">
                <div class="absolute left-3.5 inset-y-0 flex items-center justify-center text-zinc-300 group-focus-within:text-black transition-colors duration-500 pointer-events-none z-10">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </form>

            <!-- Action Icons Section -->
            <div class="flex items-center gap-6 pl-6 border-l border-zinc-100">
                <!-- Favorites Icon -->
                <a href="{{ route('favorites.index') }}" class="relative inline-flex items-center p-1 text-zinc-600 hover:text-black transition-colors" title="Favorites">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    @php
                        $favCount = 0;
                        if(auth()->check()) {
                            $favCount = \App\Models\Favorite::where('user_id', auth()->id())->count();
                        } else {
                            $favCount = \App\Models\Favorite::where('session_id', session()->getId())->count();
                        }
                    @endphp
                    @if($favCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 z-20 flex items-center justify-center min-w-[20px] h-[20px] px-1 bg-black text-white text-[10px] font-black rounded-full border border-white">{{ $favCount }}</span>
                    @endif
                </a>

                <!-- Cart Icon -->
                <a href="{{ route('cart.index') }}" class="relative inline-flex items-center p-1 text-zinc-600 hover:text-black transition-colors" title="Cart">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    @php
                        $cartCount = 0;
                        if(auth()->check()) {
                            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->first()?->items()->sum('quantity') ?? 0;
                        } else {
                            $cartCount = \App\Models\Cart::where('session_id', session()->getId())->first()?->items()->sum('quantity') ?? 0;
                        }
                    @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 z-20 flex items-center justify-center min-w-[20px] h-[20px] px-1 bg-black text-white text-[10px] font-black rounded-full border border-white">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Mobile Burger -->
        <div class="md:hidden flex-1 flex justify-end">
            <button class="p-2 text-zinc-600 hover:text-black transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>
    </div>
</header>
