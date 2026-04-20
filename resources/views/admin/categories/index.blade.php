@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-normal text-gray-800">Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-4 py-1.5 bg-blue-600 border border-blue-700 text-xs font-bold text-white uppercase tracking-widest hover:bg-blue-700 transition duration-150">
            Add New Category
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
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Image</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-center">Status</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Name</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Slug</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Parent</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @forelse($categories as $category)
                    <tr class="bg-white hover:bg-zinc-50/50 transition duration-75">
                        <td class="px-6 py-4">
                            <div class="w-12 h-12 bg-zinc-100 border border-zinc-100 overflow-hidden flex-shrink-0">
                                @if($category->image_path)
                                    <img src="{{ $category->image_url }}" class="w-full h-full object-cover">
                                @else
                                    <div class="flex items-center justify-center w-full h-full text-zinc-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($category->is_active)
                                <span class="px-2 py-1 text-[9px] font-black uppercase tracking-widest border border-green-200 bg-green-50 text-green-700">Active</span>
                            @else
                                <span class="px-2 py-1 text-[9px] font-black uppercase tracking-widest border border-red-200 bg-red-50 text-red-700">Hidden</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-black text-zinc-900">
                            {{ $category->name }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-[10px] font-black uppercase tracking-[0.1em] text-zinc-400">
                                {{ $category->slug }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($category->parent)
                                <span class="text-xs font-bold text-zinc-600">{{ $category->parent->name }}</span>
                            @else
                                <span class="text-[10px] text-zinc-300 italic uppercase font-bold tracking-widest">Master</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800 font-bold text-xs uppercase tracking-widest underline underline-offset-4">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this category?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-bold text-xs uppercase tracking-widest">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-zinc-400 italic">No categories found in the database.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($categories->hasPages())
            <div class="px-6 py-4 bg-zinc-50 border-t border-zinc-200">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
