@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between border-b pb-4 border-zinc-200">
        <h1 class="text-3xl font-normal text-zinc-900">Add New Category</h1>
        <a href="{{ route('admin.categories.index') }}" class="text-blue-600 hover:text-blue-800 font-bold text-xs uppercase tracking-widest underline underline-offset-4 flex items-center transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Inventory
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 mb-6 border-l-4 border-red-500 bg-white shadow-sm text-sm text-red-800" role="alert">
            <span class="font-black uppercase text-[10px] tracking-widest mb-2 block">Validation Blocked</span>
            <ul class="list-disc ml-5 font-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-2xl bg-white border border-zinc-200 shadow-sm overflow-hidden">
        <div class="px-6 py-3 border-b border-zinc-200 bg-zinc-50">
            <h2 class="text-[11px] font-black uppercase tracking-widest text-zinc-800">Cluster Definition</h2>
        </div>
        
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label for="name" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Category Identification</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 focus:border-blue-500 py-2.5 transition" required autofocus placeholder="Enter category title">
                </div>

                <div>
                    <label for="slug" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">URL Logic (Slug)</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug') }}" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 focus:border-blue-500 py-2.5 transition" placeholder="auto-generated if empty">
                </div>
            </div>

            <div>
                <label for="parent_id" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Structural Dependency</label>
                <select name="parent_id" id="parent_id" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 focus:border-blue-500 py-2.5 transition">
                    <option value="">None (Top Level Root)</option>
                    @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="description" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Operational Context</label>
                <textarea name="description" id="description" rows="4" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 focus:border-blue-500 py-2.5 transition">{{ old('description') }}</textarea>
            </div>

            <div class="pt-6 border-t border-zinc-100">
                <label class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-4">Master Visual Asset</label>
                <input type="file" name="image" id="image" class="block w-full text-xs text-zinc-500 font-bold file:mr-4 file:py-2 file:px-4 file:border file:border-zinc-200 file:bg-zinc-100 file:text-zinc-600 file:text-[10px] file:font-black file:uppercase file:tracking-widest hover:file:bg-zinc-200 transition">
            </div>

            <div class="flex items-center space-x-4 p-4 bg-zinc-50 border border-zinc-100 cursor-pointer group transition">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked class="h-5 w-5 text-blue-600 border-zinc-300 focus:ring-blue-500 cursor-pointer transition">
                <label for="is_active" class="text-[11px] font-black uppercase tracking-widest text-zinc-500 group-hover:text-zinc-800 cursor-pointer flex-1 transition">Enable connectivity (Visible to public)</label>
            </div>

            <div class="flex items-center justify-end pt-8 border-t border-zinc-100 mt-6">
                <button type="submit" class="inline-flex items-center px-8 py-3 bg-blue-600 text-[10px] font-black text-white uppercase tracking-[0.2em] shadow-lg shadow-blue-500/20 hover:bg-blue-700 active:scale-95 transition duration-150">
                    Initialize Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
