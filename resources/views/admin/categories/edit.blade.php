@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-normal text-zinc-900">Edit Category</h1>
        <a href="{{ route('admin.categories.index') }}" class="text-blue-600 hover:text-blue-800 font-bold text-xs uppercase tracking-widest underline underline-offset-4 flex items-center transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Queue
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 mb-6 border-l-4 border-red-500 bg-white shadow-sm text-sm text-red-800" role="alert">
            <span class="font-black uppercase text-[10px] tracking-widest mb-2 block">System Conflict: Validation Blocks</span>
            <ul class="list-disc ml-5 font-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        @csrf
        @method('PATCH')
        
        <!-- Main Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Identity & Permalink -->
            <div class="wp-box p-8 space-y-8">
                <div>
                    <label for="name" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 font-black">Category Label</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="block w-full border-zinc-200 bg-white text-xl font-bold focus:ring-blue-500 py-3 transition shadow-sm" required autofocus>
                </div>

                <div>
                    <label for="slug" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 font-black">URL Segment (Slug)</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 py-2.5 transition" required>
                </div>
            </div>

            <!-- Description -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Manifest Summary</h2>
                </div>
                <div class="p-0">
                    <textarea name="description" id="description" rows="8" class="block w-full border-none bg-white text-sm font-medium focus:ring-0 p-6 leading-relaxed translation" placeholder="Describe this cluster's purpose...">{{ old('description', $category->description) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Publish Box -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">System Execution</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center space-x-3 px-2">
                        <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-[11px] font-bold text-zinc-500 uppercase tracking-widest">Visibility:</span>
                        <select name="is_active" class="border-none bg-transparent p-0 text-[11px] font-black uppercase text-blue-600 focus:ring-0 cursor-pointer">
                            <option value="1" {{ $category->is_active ? 'selected' : '' }}>Public Connection</option>
                            <option value="0" {{ !$category->is_active ? 'selected' : '' }}>Void / Hidden</option>
                        </select>
                    </div>

                    <div class="pt-4 border-t border-zinc-100">
                        <button type="submit" class="wp-btn-primary w-full py-4">
                            Propagate Changes
                        </button>
                    </div>
                </div>
            </div>

            <!-- Hierarchy Box -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Network Position</h2>
                </div>
                <div class="p-6">
                    <label for="parent_id" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 font-black">Parent Hierarchy</label>
                    <select name="parent_id" id="parent_id" class="block w-full border-zinc-200 bg-zinc-50 text-xs font-bold focus:ring-blue-500 py-2.5 transition">
                        <option value="">Root Cluster (Top Level)</option>
                        @foreach($parentCategories as $parent)
                            @if($parent->id !== $category->id)
                                <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Image Asset Box -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Visual Cluster Hash</h2>
                </div>
                <div class="p-6 space-y-4 text-center">
                    @if($category->image_path)
                        <div class="aspect-square border border-zinc-100 bg-zinc-50 overflow-hidden relative group mx-auto w-32">
                            <img src="{{ $category->image_url }}" class="w-full h-full object-cover grayscale hover:grayscale-0 transition">
                        </div>
                    @endif
                    
                    <div class="relative group mt-4">
                        <div class="w-full h-24 border-2 border-dashed border-zinc-200 flex flex-col items-center justify-center space-y-1 group-hover:border-blue-400 transition cursor-pointer">
                            <svg class="w-4 h-4 text-zinc-200 group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span class="text-[8px] font-black uppercase tracking-widest text-zinc-400">Replace Asset</span>
                        </div>
                        <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
