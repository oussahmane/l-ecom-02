@extends('layouts.store')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-8 py-20">
        <header class="mb-16">
            <h1 class="text-4xl font-black uppercase tracking-tighter text-black mb-4">My Wishlist</h1>
            <p class="text-zinc-500 text-sm uppercase tracking-widest font-bold">Your curated selection</p>
        </header>

        @if(session('success'))
            <div class="mb-12 p-6 bg-black text-white text-[10px] font-black uppercase tracking-[0.2em] flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="hover:opacity-50">Close</button>
            </div>
        @endif

        @if($favorites->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                @foreach($favorites as $favorite)
                    <div class="product-box bg-white overflow-hidden group">
                        <div class="relative">
                            <a href="{{ route('shop.show', $favorite->product->slug) }}" class="block aspect-[4/5] bg-zinc-50">
                                <img src="{{ $favorite->product->image_url }}" alt="{{ $favorite->product->name }}" class="w-full h-full object-cover">
                            </a>
                            
                            <!-- Persistent Remove Action (Top Right) -->
                            <div class="absolute top-4 right-4 z-30">
                                <form action="{{ route('favorites.destroy', $favorite) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-10 h-10 bg-white/90 backdrop-blur-sm shadow-xl rounded-full flex items-center justify-center text-red-500 hover:bg-red-500 hover:text-white transition-all transform hover:scale-110 active:scale-95" title="Remove from Wishlist">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="p-8 text-center space-y-4">
                            <div class="space-y-1">
                                <p class="text-[9px] font-bold text-zinc-400 uppercase tracking-widest">{{ $favorite->product->category->name ?? 'Collection' }}</p>
                                <h3 class="text-[13px] font-black uppercase tracking-tight truncate">
                                    <a href="{{ route('shop.show', $favorite->product->slug) }}">{{ $favorite->product->name }}</a>
                                </h3>
                            </div>
                            <div class="text-sm font-black text-black">
                                {{ number_format($favorite->product->price, 0) }} DZD
                            </div>
                            <div class="pt-4 mt-4 border-t border-zinc-50">
                                <a href="{{ route('shop.show', $favorite->product->slug) }}" class="w-full h-12 bg-black text-white text-[10px] font-black uppercase tracking-[0.2em] flex items-center justify-center hover:bg-zinc-800 transition">
                                    View Options
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20 border border-zinc-100 bg-white">
                <svg class="w-16 h-16 mx-auto text-zinc-200 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                <h2 class="text-xl font-black uppercase tracking-tight text-black mb-4">Your Wishlist is Empty</h2>
                <p class="text-sm text-zinc-500 mb-8 max-w-md mx-auto">Explore our collection and save the pieces you love to curate your own personal selection.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center justify-center px-8 h-14 bg-black text-white text-[11px] font-black uppercase tracking-[0.2em] hover:bg-zinc-800 transition-colors">
                    Start Exploring
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
