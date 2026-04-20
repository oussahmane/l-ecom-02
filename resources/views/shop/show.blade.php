@extends('layouts.store')

@section('content')
<div class="py-20" x-data="{ 
    selectedImage: '{{ $product->image_url }}',
    selectedSize: null,
    quantity: 1
}">
    <div class="max-w-[1240px] mx-auto px-6">
        <!-- Breadcrumbs: Small & Clean -->
        <nav class="flex mb-20 text-[10px] font-black uppercase tracking-[0.3em] text-zinc-300">
            <a href="/" class="hover:text-black">Home</a>
            <span class="mx-5">/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-black">Shop</a>
            <span class="mx-5">/</span>
            <span class="text-black italic tracking-widest">{{ $product->name }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row gap-20" x-data="{ 
            selectedImage: '{{ $product->image_url }}',
            selectedSize: null,
            selectedColor: null,
            quantity: 1
        }">
            <!-- Product Gallery: Boxed -->
            <div class="w-full lg:w-3/5">
                <div class="product-box">
                    <div class="aspect-[4/5] bg-zinc-50 overflow-hidden relative cursor-crosshair"
                         x-data="{ 
                            zoomOut: false, 
                            bgX: '50%', 
                            bgY: '50%',
                            updateZoom(e, el) {
                                const rect = el.getBoundingClientRect();
                                const x = e.clientX - rect.left;
                                const y = e.clientY - rect.top;
                                this.bgX = `${(x / rect.width) * 100}%`;
                                this.bgY = `${(y / rect.height) * 100}%`;
                            }
                         }"
                         @mouseenter="zoomOut = true"
                         @mouseleave="zoomOut = false"
                         @mousemove="updateZoom($event, $el)"
                    >
                        <img :src="selectedImage" alt="{{ $product->name }}" class="w-full h-full object-cover transition-opacity duration-200" :class="zoomOut ? 'opacity-0' : 'opacity-100'">
                        
                        <div class="absolute inset-0 pointer-events-none transition-opacity duration-200"
                             :class="zoomOut ? 'opacity-100' : 'opacity-0'"
                             :style="`background-image: url('${selectedImage}'); background-position: ${bgX} ${bgY}; background-size: 250%; background-repeat: no-repeat;`"
                        ></div>
                    </div>
                </div>

                <!-- Thumbnails -->
                @if($product->images->count() > 1)
                    <div class="grid grid-cols-5 gap-6 mt-8">
                        @foreach($product->images as $image)
                            <button @click="selectedImage = '{{ asset('storage/' . $image->image_path) }}'" 
                                    class="product-box aspect-square transition"
                                    :class="selectedImage === '{{ asset('storage/' . $image->image_path) }}' ? 'border-black' : 'border-zinc-200'"
                            >
                                <img src="{{ asset('storage/' . $image->image_path) }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Product Details: Clean Stacks -->
            <div class="w-full lg:w-2/5 space-y-12">
                <div class="space-y-6">
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-zinc-400 block">{{ $product->category->name }}</span>
                    <h1 class="text-4xl md:text-5xl font-black uppercase tracking-tighter text-black font-display leading-[0.9]">{{ $product->name }}</h1>
                    
                    <div class="flex items-center gap-8">
                        @if($product->sale_price)
                            <span class="text-4xl font-black text-black">{{ number_format($product->sale_price, 0) }} DZD</span>
                            <span class="text-2xl text-zinc-300 line-through font-bold">{{ number_format($product->price, 0) }} DZD</span>
                        @else
                            <span class="text-4xl font-black text-black">{{ number_format($product->price, 0) }} DZD</span>
                        @endif
                    </div>
                </div>

                <div class="pt-12 border-t border-zinc-100 space-y-8">
                    <p class="text-[13px] text-zinc-500 leading-relaxed font-medium">
                        {{ $product->description }}
                    </p>
                </div>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.store') }}" method="POST" class="pt-12 border-t border-zinc-100 space-y-12">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <!-- Color Selection -->

                    @if($errors->any())
                        <div class="bg-red-50/50 border border-red-100 text-red-800 p-6 z-50">
                            <span class="text-[10px] uppercase font-black tracking-widest block mb-1">Error</span>
                            <ul class="text-xs font-bold text-red-600 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($product->colors->count() > 0)
                    <div class="space-y-6">
                        <label class="text-[11px] font-black uppercase tracking-widest text-black">Select Palette</label>
                        <div class="flex flex-wrap gap-4">
                            @foreach($product->colors as $color)
                                <label class="cursor-pointer group relative">
                                    <input type="radio" name="product_color_id" value="{{ $color->id }}" x-model="selectedColor" class="hidden">
                                    <div 
                                        class="w-10 h-10 rounded-full border-2 transition-all duration-300 flex items-center justify-center"
                                        :class="selectedColor == '{{ $color->id }}' ? 'border-black scale-110' : 'border-zinc-100 hover:border-zinc-300'"
                                        style="background-color: {{ $color->hex }}"
                                    >
                                        <svg x-show="selectedColor == '{{ $color->id }}'" class="w-4 h-4 text-white drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-[8px] font-black uppercase tracking-tighter text-zinc-400 opacity-0 group-hover:opacity-100 transition whitespace-nowrap">{{ $color->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Size Selection -->
                    @if($product->sizes->count() > 0)
                    <div class="space-y-6 pt-6">
                        <label class="text-[11px] font-black uppercase tracking-widest text-black">Select Dimension</label>
                        <div class="flex flex-wrap gap-3">
                            @foreach($product->sizes as $size)
                                <label class="cursor-pointer">
                                    <input type="radio" name="product_size_id" value="{{ $size->id }}" x-model="selectedSize" class="hidden">
                                    <div 
                                        class="min-w-[4rem] px-4 h-12 border text-[11px] font-black uppercase flex items-center justify-center transition-all duration-300"
                                        :class="selectedSize == '{{ $size->id }}' ? 'bg-black border-black text-white' : 'bg-white border-zinc-200 text-zinc-400 hover:border-black hover:text-black'"
                                    >
                                        {{ $size->size }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                        <!-- Quantity & Action -->
                        <div class="space-y-10">
                            <div class="flex flex-col sm:flex-row gap-6">
                                <div class="flex items-center border border-zinc-200 h-16 bg-white px-2">
                                    <button type="button" @click="if(quantity > 1) quantity--" class="w-12 text-zinc-400 hover:text-black font-black font-display">-</button>
                                    <input type="text" name="quantity" x-model="quantity" readonly class="w-12 text-center border-none bg-transparent text-sm font-black p-0">
                                    <button type="button" @click="quantity++" class="w-12 text-zinc-400 hover:text-black font-black font-display">+</button>
                                </div>
                                
                                <button 
                                    type="submit"
                                    class="flex-1 btn-primary h-16"
                                >
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Add to Favorites (Standalone Form) -->
                    <form action="{{ route('favorites.store') }}" method="POST" class="pt-6">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="w-full h-16 border-2 border-zinc-100 flex items-center justify-center gap-4 text-black hover:border-black transition-all duration-300 uppercase text-[10px] font-black tracking-widest">
                            <svg class="w-6 h-6 border-zinc-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            Add to Wishlist
                        </button>
                    </form>

                    <div class="pt-10">
                        <div class="flex items-center justify-center gap-4 py-8 bg-zinc-50 border border-zinc-100">
                            <span class="text-[10px] font-black uppercase tracking-[0.25em] text-zinc-400">Domestic Cash on Delivery Only</span>
                        </div>
                    </div>
            </div>
        </div>

        <!-- Related Items -->
        @if($relatedProducts->count() > 0)
            <section class="mt-40 pt-28 border-t border-zinc-100">
                <div class="text-center mb-20 space-y-4">
                    <span class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-300 block">Related Selection</span>
                    <h2 class="text-3xl font-black uppercase tracking-tight font-display">May Be Required</h2>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    @foreach($relatedProducts as $relProduct)
                        <div class="product-box group" x-data>
                            <div class="relative overflow-hidden bg-white aspect-square w-full">
                                <a href="{{ route('shop.show', $relProduct->slug) }}" class="block w-full h-full">
                                    <img src="{{ $relProduct->image_url }}" class="w-full h-full object-cover block transition-all duration-700 group-hover:scale-105">
                                </a>
                                
                                <!-- Top-Right Actions (Isolated) -->
                                <div class="absolute top-4 right-4 z-50 transition-opacity duration-300 opacity-0 group-hover:opacity-100">
                                    <form action="{{ route('favorites.store') }}" method="POST" @click.stop>
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $relProduct->id }}">
                                        <button type="submit" class="w-11 h-11 bg-white shadow-xl rounded-full flex items-center justify-center text-black hover:bg-black hover:text-white transition-all duration-300 transform hover:scale-110 active:scale-95" title="Add to Wishlist">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                        </button>
                                    </form>
                                </div>

                                <!-- Quick View Center Overlay -->
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-20 pointer-events-none">
                                    <a href="{{ route('shop.show', $relProduct->slug) }}" class="px-8 py-4 bg-white/90 backdrop-blur-sm shadow-2xl text-[10px] font-black uppercase tracking-[0.3em] text-black transform translate-y-10 group-hover:translate-y-0 transition-all duration-500 hover:bg-black hover:text-white pointer-events-auto">
                                        Quick View
                                    </a>
                                </div>
                            </div>
                            <div class="p-4 pt-2 text-center space-y-2">
                                <p class="text-[9px] font-bold text-zinc-400 uppercase tracking-widest">{{ $relProduct->category->name }}</p>
                                <h3 class="text-xs font-black uppercase truncate"><a href="{{ route('shop.show', $relProduct->slug) }}">{{ $relProduct->name }}</a></h3>
                                <div class="text-[13px] font-black text-black pt-2">
                                    {{ number_format($relProduct->price, 0) }} DZD
                                </div>
                                <div class="flex pt-4 mt-2">
                                    <form action="{{ route('cart.store') }}" method="POST" class="w-full">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $relProduct->id }}">
                                        @if($relProduct->sizes->count() > 0)
                                            <input type="hidden" name="product_size_id" value="{{ $relProduct->sizes->first()->id }}">
                                        @endif
                                        @if(isset($relProduct->colors) && $relProduct->colors->count() > 0)
                                            <input type="hidden" name="product_color_id" value="{{ $relProduct->colors->first()->id }}">
                                        @endif
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-full bg-black text-white text-[10px] font-black uppercase tracking-[0.2em] py-3 flex items-center justify-center hover:bg-zinc-800 transition">
                                            Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
