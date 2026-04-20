@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-normal text-gray-800">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-1.5 bg-blue-600 border border-blue-700 text-xs font-bold text-white uppercase tracking-widest hover:bg-blue-700 transition duration-150">
            Add New Product
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 mb-6 border-l-4 border-green-500 bg-white shadow-sm text-sm text-zinc-800" role="alert">
            <span class="font-bold">Success:</span> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-zinc-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="text-[11px] text-zinc-800 uppercase bg-zinc-50 border-b border-zinc-200">
                <tr>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Product</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Category</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-center">Audience</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Price</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-center">Stock</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-center">Status</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @forelse($products as $product)
                    <tr class="bg-white hover:bg-zinc-50/50 transition duration-75">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-zinc-100 border border-zinc-200 overflow-hidden flex-shrink-0">
                                    @if($product->primaryImage)
                                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="flex items-center justify-center w-full h-full text-zinc-300">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-bold text-zinc-900 text-sm">{{ $product->name }}</span>
                                    <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest">{{ $product->slug }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-bold text-zinc-600">
                                {{ $product->category->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-[9px] uppercase font-black tracking-[0.2em] text-zinc-400 leading-none mb-1">{{ $product->age_group }}</span>
                                <span class="text-[11px] font-bold text-zinc-700">{{ $product->gender }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($product->sale_price)
                                <div class="flex flex-col">
                                    <span class="text-[10px] line-through text-zinc-300">{{ number_format($product->price, 0) }} DZD</span>
                                    <span class="font-black text-blue-600 text-sm">{{ number_format($product->sale_price, 0) }} DZD</span>
                                </div>
                            @else
                                <span class="font-black text-zinc-900 text-sm">{{ number_format($product->price, 0) }} DZD</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($product->stock <= 5)
                                <span class="text-red-600 font-black px-2 py-0.5 bg-red-50 border border-red-100 italic">{{ $product->stock }} LO</span>
                            @else
                                <span class="font-bold text-zinc-800">{{ $product->stock }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($product->is_active)
                                <span class="px-2 py-1 text-[9px] font-black uppercase tracking-widest border border-green-200 bg-green-50 text-green-700">Online</span>
                            @else
                                <span class="px-2 py-1 text-[9px] font-black uppercase tracking-widest border border-red-200 bg-red-50 text-red-700">Offline</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:text-blue-800 font-bold text-xs uppercase tracking-widest underline underline-offset-4">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-bold text-xs uppercase tracking-widest">Thrash</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-zinc-400 italic">No products matched your criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($products->hasPages())
            <div class="px-6 py-4 bg-zinc-50 border-t border-zinc-200">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
