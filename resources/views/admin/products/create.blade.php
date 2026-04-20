@extends('layouts.admin')

@section('content')
<div class="space-y-10" x-data="{ 
    sizes: [],
    colors: [],
    addSize() { this.sizes.push({ size: '', stock: 0 }) },
    removeSize(index) { this.sizes.splice(index, 1) },
    addColor() { this.colors.push({ name: '', hex: '#000000' }) },
    removeColor(index) { this.colors.splice(index, 1) }
}">
    <div class="flex items-center justify-between border-b pb-4 border-zinc-200">
        <h1 class="text-3xl font-normal text-zinc-900">Archive New Product</h1>
        <a href="{{ route('admin.products.index') }}" class="text-blue-600 hover:text-blue-800 font-bold text-xs uppercase tracking-widest underline underline-offset-4 flex items-center transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Inventory
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 mb-6 border-l-4 border-red-500 bg-white shadow-sm text-sm text-red-800" role="alert">
            <span class="font-black uppercase text-[10px] tracking-widest mb-2 block">System Conflict: Validation Failed</span>
            <ul class="list-disc ml-5 font-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        @csrf
        
        <!-- Primary Configuration -->
        <div class="lg:col-span-2 space-y-10">
            <div class="bg-white border border-zinc-200 shadow-sm overflow-hidden">
                <div class="px-6 py-3 border-b border-zinc-200 bg-zinc-50">
                    <h2 class="text-[11px] font-black uppercase tracking-widest text-zinc-800">Operational Blueprint</h2>
                </div>
                <div class="p-8 space-y-8">
                    <div>
                        <label for="name" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Product Designation</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 focus:border-blue-500 py-2.5 transition" required autofocus placeholder="Enter model name">
                    </div>

                    <div>
                        <label for="description" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Technical Description</label>
                        <textarea name="description" id="description" rows="6" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 focus:border-blue-500 py-2.5 transition" required placeholder="Describe materials, fits, and features">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-6 border-t border-zinc-100">
                        <div class="md:col-span-1">
                            <label for="price" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Primary Rate (DZD)</label>
                            <input type="number" step="1" name="price" id="price" value="{{ old('price') }}" class="block w-full border-zinc-200 bg-zinc-50 text-lg font-black text-zinc-900 focus:ring-blue-500 focus:border-blue-500 py-2.5 transition" required>
                        </div>
                        <div class="md:col-span-1">
                            <label for="sale_price" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Campaign Rate (Optional)</label>
                            <input type="number" step="1" name="sale_price" id="sale_price" value="{{ old('sale_price') }}" class="block w-full border-zinc-200 bg-blue-50/30 text-lg font-black text-blue-600 focus:ring-blue-500 focus:border-blue-500 py-2.5 transition">
                        </div>
                        <div class="md:col-span-1">
                            <label for="stock" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Bulk Inventory Count</label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 focus:border-blue-500 py-2.5 transition" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Variant Matrix -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <!-- Palette Configuration (Colors) -->
                <div class="bg-white border border-zinc-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="px-6 py-3 border-b border-zinc-200 bg-zinc-50 flex items-center justify-between">
                        <h2 class="text-[11px] font-black uppercase tracking-widest text-zinc-800">Palette Matrix</h2>
                        <button type="button" @click="addColor()" class="text-blue-600 hover:text-blue-800 text-[10px] font-black uppercase tracking-widest transition flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            Append Color
                        </button>
                    </div>
                    <div class="p-6 space-y-4 flex-1">
                        <template x-for="(color, index) in colors" :key="index">
                            <div class="flex items-center space-x-3 p-3 bg-zinc-50 border border-zinc-100 transition">
                                <div class="flex-1">
                                    <input type="text" :name="'colors[' + index + '][name]'" x-model="color.name" placeholder="Label" class="block w-full border-zinc-200 bg-white text-[11px] font-bold uppercase tracking-widest focus:ring-blue-500 py-1.5 transition">
                                </div>
                                <div class="w-20">
                                    <input type="color" :name="'colors[' + index + '][hex]'" x-model="color.hex" class="block w-full h-8 border-none bg-transparent cursor-pointer">
                                </div>
                                <button type="button" @click="removeColor(index)" class="text-zinc-300 hover:text-red-500 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </template>
                        <div x-show="colors.length === 0" class="text-[10px] font-bold text-zinc-400 italic text-center py-4">No palette defined.</div>
                    </div>
                </div>

                <!-- Sizing & Scale (Sizes) -->
                <div class="bg-white border border-zinc-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="px-6 py-3 border-b border-zinc-200 bg-zinc-50 flex items-center justify-between">
                        <h2 class="text-[11px] font-black uppercase tracking-widest text-zinc-800">Sizing Matrix</h2>
                        <button type="button" @click="addSize()" class="text-blue-600 hover:text-blue-800 text-[10px] font-black uppercase tracking-widest transition flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            Append Size
                        </button>
                    </div>
                    <div class="p-6 space-y-4 flex-1">
                        <template x-for="(size, index) in sizes" :key="index">
                            <div class="flex items-center space-x-3 p-3 bg-zinc-50 border border-zinc-100 transition">
                                <div class="flex-1">
                                    <input type="text" :name="'sizes[' + index + '][size]'" x-model="size.size" placeholder="Scale" class="block w-full border-zinc-200 bg-white text-[11px] font-black uppercase tracking-widest focus:ring-blue-500 py-1.5 transition" required>
                                </div>
                                <div class="w-20">
                                    <input type="number" :name="'sizes[' + index + '][stock]'" x-model="size.stock" placeholder="Qty" class="block w-full border-zinc-200 bg-white text-[11px] font-bold focus:ring-blue-500 py-1.5 transition" required min="0">
                                </div>
                                <button type="button" @click="removeSize(index)" class="text-zinc-300 hover:text-red-500 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </template>
                        <div x-show="sizes.length === 0" class="text-[10px] font-bold text-zinc-400 italic text-center py-4">No sizes defined.</div>
                    </div>
                </div>
            </div>

            <!-- Asset Integration -->
            <div class="bg-white border border-zinc-200 shadow-sm overflow-hidden">
                <div class="px-6 py-3 border-b border-zinc-200 bg-zinc-50">
                    <h2 class="text-[11px] font-black uppercase tracking-widest text-zinc-800">Asset Integration</h2>
                </div>
                <div class="p-8">
                    <div class="relative group">
                        <div class="w-full h-40 border-2 border-dashed border-zinc-200 flex flex-col items-center justify-center space-y-4 group-hover:border-blue-400 transition cursor-pointer bg-zinc-50">
                            <svg class="w-12 h-12 text-zinc-200 group-hover:text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            <span class="text-[10px] font-black uppercase tracking-widest text-zinc-400 group-hover:text-zinc-800">Batch Upload Model Imagery</span>
                        </div>
                        <input type="file" name="images[]" multiple class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                    <p class="mt-4 text-[9px] font-bold text-zinc-400 uppercase tracking-tighter">First asset will be assigned 'Master' priority status.</p>
                </div>
            </div>
        </div>

        <!-- System Meta -->
        <div class="space-y-10">
            <div class="bg-white border border-zinc-200 shadow-sm overflow-hidden">
                <div class="px-6 py-3 border-b border-zinc-200 bg-zinc-50">
                    <h2 class="text-[11px] font-black uppercase tracking-widest text-zinc-800">Classification Tags</h2>
                </div>
                <div class="p-8 space-y-8">
                    <div>
                        <label for="category_id" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Category Cluster</label>
                        <select name="category_id" id="category_id" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 py-2.5 transition" required>
                            <option value="">Select Cluster</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="age_group" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Target Segment</label>
                        <select name="age_group" id="age_group" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 py-2.5 transition" required>
                            <option value="adult" {{ old('age_group') == 'adult' ? 'selected' : '' }}>Adult Demographic</option>
                            <option value="kid" {{ old('age_group') == 'kid' ? 'selected' : '' }}>Kid Demographic</option>
                            <option value="baby" {{ old('age_group') == 'baby' ? 'selected' : '' }}>Infant Demographic</option>
                        </select>
                    </div>

                    <div>
                        <label for="gender" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2">Target Gender</label>
                        <select name="gender" id="gender" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 py-2.5 transition" required>
                            <option value="unisex" {{ old('gender') == 'unisex' ? 'selected' : '' }}>Unisex Gear</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male Gear</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female Gear</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Deployment Control -->
            <div class="bg-[#1d2327] border border-black p-8 space-y-6">
                <h2 class="text-[11px] font-black uppercase tracking-widest text-white border-b border-white/5 pb-4 mb-6">Deployment Matrix</h2>
                
                <div class="flex items-center justify-between p-4 bg-white/5 border border-white/5 cursor-pointer group hover:bg-white/10 transition">
                    <span class="text-[10px] font-black uppercase tracking-widest text-zinc-500 group-hover:text-white transition">Priority Showcase</span>
                    <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="h-5 w-5 text-blue-600 border-none bg-zinc-800 rounded focus:ring-blue-500 transition">
                </div>

                <div class="flex items-center justify-between p-4 bg-white/5 border border-white/5 cursor-pointer group hover:bg-white/10 transition">
                    <span class="text-[10px] font-black uppercase tracking-widest text-zinc-500 group-hover:text-white transition">Engine Availability</span>
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked class="h-5 w-5 text-emerald-600 border-none bg-zinc-800 rounded focus:ring-emerald-500 transition">
                </div>

                <div class="pt-6 border-t border-white/5">
                    <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-black uppercase tracking-[0.2em] shadow-xl shadow-blue-500/20 transition duration-150 active:scale-95 font-bold">
                        Archive & Deploy Model
                    </button>
                    <p class="mt-4 text-[9px] text-zinc-500 font-bold italic text-center uppercase tracking-tighter">Assets are non-reversible once cataloged.</p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
