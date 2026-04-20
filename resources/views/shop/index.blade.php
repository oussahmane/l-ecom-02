@extends('layouts.store')

@section('title', 'Collections')

@section('content')
<div class="py-20">
    <div class="max-w-[1240px] mx-auto px-6">
        
        <!-- Page Header -->
        <div class="mb-20 pb-12 border-b border-zinc-200 flex flex-col md:flex-row justify-between items-end gap-10">
            <div>
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-400 mb-4 block">Archive</span>
                <h1 class="text-5xl font-black uppercase tracking-tighter text-black font-display">
                    @if(request('category'))
                        {{ $categories->firstWhere('slug', request('category'))->name ?? 'Collection' }}
                    @else
                        The Shop
                    @endif
                </h1>
            </div>
            <div class="flex items-center gap-10">
                 <p class="text-[10px] font-black uppercase tracking-widest text-[#333333]">Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} pieces</p>
                 <form action="{{ route('shop.index') }}" method="GET" class="hidden md:block">
                    @foreach(request()->except(['sort', 'page']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <select name="sort" onchange="this.form.submit()" class="border-zinc-200 text-[11px] font-black uppercase tracking-widest px-6 py-3 bg-white focus:border-black outline-none transition">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Latest</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price Low</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price High</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-20">
            <!-- Sidebar: Classic Clean -->
            <aside class="w-full lg:w-64 space-y-16">
                <!-- Mobile Filter Trigger (Could be added here) -->

                <!-- Categories -->
                <section>
                    <h3 class="text-[11px] font-black uppercase tracking-[0.25em] text-zinc-300 mb-8 border-b border-zinc-100 pb-2">Collections</h3>
                    <ul class="space-y-5">
                        <li>
                            <a href="{{ route('shop.index', request()->except('category')) }}" class="text-xs font-bold uppercase tracking-widest {{ !request('category') ? 'text-black' : 'text-zinc-500 hover:text-black' }}"> All Archive </a>
                        </li>
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('shop.index', array_merge(request()->query(), ['category' => $category->slug])) }}" class="text-xs font-bold uppercase tracking-widest {{ request('category') == $category->slug ? 'text-black' : 'text-zinc-500 hover:text-black' }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <!-- Filters -->
                <section>
                    <h3 class="text-[11px] font-black uppercase tracking-[0.25em] text-zinc-300 mb-8 border-b border-zinc-100 pb-2">Filters</h3>
                    <div class="space-y-10">
                        @foreach(['adult' => 'Adult', 'kid' => 'Kids', 'baby' => 'Baby'] as $group => $label)
                            <div>
                                <p class="text-[10px] font-black uppercase text-zinc-400 mb-5">{{ $label }}</p>
                                <div class="flex flex-wrap gap-2 text-[10px] font-black uppercase">
                                    @foreach(['male', 'female', 'unisex'] as $g)
                                        @php
                                            $isActive = request('age_group') == $group && request('gender') == $g;
                                            $url = $isActive 
                                                ? route('shop.index', request()->except(['age_group', 'gender']))
                                                : route('shop.index', array_merge(request()->query(), ['age_group' => $group, 'gender' => $g]));
                                        @endphp
                                        <a href="{{ $url }}" class="px-5 py-3 border tracking-widest {{ $isActive ? 'bg-black text-white border-black' : 'bg-white text-zinc-400 border-zinc-200 hover:border-black' }}">
                                            {{ $g }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </aside>

            <!-- Product Grid -->
            <div class="flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
                    @forelse($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @empty
                        <div class="col-span-full py-40 text-center space-y-8 bg-white border border-zinc-100">
                            <p class="text-zinc-400 uppercase font-black tracking-widest text-xs">No items discovered in this collection.</p>
                            <a href="{{ route('shop.index') }}" class="btn-outline">Reset Search</a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                    <div class="mt-24 pt-12 border-t border-zinc-100 flex flex-col items-center gap-8">
                        {{ $products->links('partials.pagination') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
