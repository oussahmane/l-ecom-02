<div class="product-box group relative" x-data>
    <div class="relative overflow-hidden bg-white aspect-square w-full">
        <a href="{{ route('shop.show', $product->slug) }}" class="block w-full h-full">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-card-image w-full h-full object-cover block">
        </a>
        
        @if($product->sale_price)
            <span class="absolute top-0 left-0 bg-black text-white text-[9px] font-black px-4 py-2 z-10 uppercase tracking-widest">Sale</span>
        @endif
    </div>

    <!-- Action Overlay (Scoped better for click handling) -->
    <div class="absolute top-4 right-4 z-[60] flex flex-col gap-3 group-hover:opacity-100 transition-opacity duration-500 opacity-0">
        <div class="flex flex-col gap-3">
            <!-- Wishlist Button -->
            <form action="{{ route('favorites.store') }}" method="POST" @click.stop>
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="w-12 h-12 bg-white shadow-xl rounded-full flex items-center justify-center text-black hover:bg-black hover:text-white transition-all duration-300 transform hover:scale-110 active:scale-95" title="Add to Wishlist">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </form>

            <!-- Quick View Link -->
            <a href="{{ route('shop.show', $product->slug) }}" @click.stop class="w-12 h-12 bg-white shadow-xl rounded-full flex items-center justify-center text-black hover:bg-black hover:text-white transition-all duration-300 transform hover:scale-110 active:scale-95" title="View Details">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Info Section -->
    <div class="p-4 pt-2 text-center space-y-3">
        <p class="text-[9px] font-bold text-zinc-400 uppercase tracking-widest">{{ $product->category->name }}</p>
        <h3 class="text-[13px] font-black uppercase tracking-tight h-10 line-clamp-2 leading-tight">
            <a href="{{ route('shop.show', $product->slug) }}" class="hover:underline underline-offset-4">{{ $product->name }}</a>
        </h3>
        <div class="pt-1">
            @if($product->sale_price)
                <div class="flex items-center justify-center gap-3">
                    <span class="text-sm font-black text-black">{{ number_format($product->sale_price, 0) }} DZD</span>
                    <span class="text-xs text-zinc-300 line-through">{{ number_format($product->price, 0) }} DZD</span>
                </div>
            @else
                <span class="text-sm font-black text-black">{{ number_format($product->price, 0) }} DZD</span>
            @endif
        </div>
        
        <!-- Add to Cart -->
        <div class="flex pt-2">
            <form action="{{ route('cart.store') }}" method="POST" class="w-full">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                @if($product->sizes->count() > 0)
                    <input type="hidden" name="product_size_id" value="{{ $product->sizes->first()->id }}">
                @endif
                @if(isset($product->colors) && $product->colors->count() > 0)
                    <input type="hidden" name="product_color_id" value="{{ $product->colors->first()->id }}">
                @endif
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="w-full bg-black text-white text-[10px] font-black uppercase tracking-[0.2em] py-4 flex items-center justify-center hover:bg-zinc-800 transition shadow-lg">
                    Add to Cart
                </button>
            </form>
        </div>
    </div>
</div>
