@extends('layouts.admin')

@section('content')
<div class="space-y-6" x-data="{ 
    sizes: {{ $product->sizes->count() ? $product->sizes->map(fn($s) => ['size' => $s->size, 'stock' => $s->stock])->toJson() : '[]' }},
    colors: {{ $product->colors->count() ? $product->colors->map(fn($c) => ['name' => $c->name, 'hex' => $c->hex])->toJson() : '[]' }},
    addSize() { this.sizes.push({ size: '', stock: 0 }) },
    removeSize(index) { this.sizes.splice(index, 1) },
    addColor() { this.colors.push({ name: '', hex: '#000000' }) },
    removeColor(index) { this.colors.splice(index, 1) }
}">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-normal text-zinc-900">Edit Product</h1>
        <a href="{{ route('admin.products.index') }}" class="text-blue-600 hover:text-blue-800 font-bold text-xs uppercase tracking-widest underline underline-offset-4 flex items-center transition">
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

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        @csrf
        @method('PATCH')
        
        <!-- Main Component Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Title & Permalink -->
            <div class="space-y-4">
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" placeholder="Enter product name here" class="block w-full border-zinc-200 bg-white text-2xl font-bold focus:ring-blue-500 py-3 px-4 transition shadow-sm" required autofocus>
                
                <div class="flex items-center space-x-2 text-xs px-1">
                    <span class="font-black text-zinc-400 uppercase tracking-widest">Permalink:</span>
                    <span class="text-zinc-400">/products/</span>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug) }}" class="border-none bg-transparent p-0 text-blue-600 font-bold underline focus:ring-0 w-auto min-w-[200px]" required>
                </div>
            </div>

            <!-- Content Area -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Universal Manifest (Description)</h2>
                </div>
                <div class="p-0">
                    <textarea name="description" id="description" rows="12" class="block w-full border-none bg-white text-sm font-medium focus:ring-0 p-6 leading-relaxed transition" required placeholder="Describe materials, fits, and technical specs...">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Product Data (Pricing & Inventory) -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Financial & Inventory Blueprint</h2>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <label for="price" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 font-black">Standard Rate (DZD)</label>
                        <input type="number" step="1" name="price" id="price" value="{{ old('price', (int)$product->price) }}" class="block w-full border-zinc-200 bg-zinc-50 text-lg font-black text-zinc-900 focus:ring-blue-500 py-2.5 transition" required>
                    </div>
                    <div>
                        <label for="sale_price" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 font-black">Campaign Rate (DZD)</label>
                        <input type="number" step="1" name="sale_price" id="sale_price" value="{{ old('sale_price', $product->sale_price ? (int)$product->sale_price : '') }}" class="block w-full border-zinc-200 bg-blue-50/30 text-lg font-black text-blue-600 focus:ring-blue-500 py-2.5 transition">
                    </div>
                    <div>
                        <label for="stock" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 font-black">Bulk Stock Count</label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" class="block w-full border-zinc-200 bg-zinc-50 text-sm font-bold focus:ring-blue-500 py-2.5 transition" required>
                    </div>
                </div>
            </div>

            <!-- Variant Matrix -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Colors -->
                <div class="wp-box flex flex-col">
                    <div class="wp-box-header">
                        <h2 class="wp-box-title">Palette Matrix</h2>
                        <button type="button" @click="addColor()" class="text-blue-600 hover:text-blue-800 text-[10px] font-black uppercase tracking-widest transition flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            Add
                        </button>
                    </div>
                    <div class="p-6 space-y-4 flex-1 bg-white">
                        <template x-for="(color, index) in colors" :key="index">
                            <div class="flex items-center space-x-3 p-3 bg-zinc-50 border border-zinc-100 transition">
                                <div class="flex-1">
                                    <input type="text" :name="'colors[' + index + '][name]'" x-model="color.name" placeholder="Name" class="block w-full border-zinc-200 bg-white text-[11px] font-bold uppercase tracking-widest focus:ring-blue-500 py-1.5 transition">
                                </div>
                                <div class="w-12">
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

                <!-- Sizes -->
                <div class="wp-box flex flex-col">
                    <div class="wp-box-header">
                        <h2 class="wp-box-title">Sizing Matrix</h2>
                        <button type="button" @click="addSize()" class="text-blue-600 hover:text-blue-800 text-[10px] font-black uppercase tracking-widest transition flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            Add
                        </button>
                    </div>
                    <div class="p-6 space-y-4 flex-1 bg-white">
                        <template x-for="(size, index) in sizes" :key="index">
                            <div class="flex items-center space-x-3 p-3 bg-zinc-50 border border-zinc-100 transition">
                                <div class="flex-1">
                                    <input type="text" :name="'sizes[' + index + '][size]'" x-model="size.size" placeholder="Size" class="block w-full border-zinc-200 bg-white text-[11px] font-black uppercase tracking-widest focus:ring-blue-500 py-1.5 transition" required>
                                </div>
                                <div class="w-20">
                                    <input type="number" :name="'sizes[' + index + '][stock]'" x-model="size.stock" placeholder="Stock" class="block w-full border-zinc-200 bg-white text-[11px] font-bold focus:ring-blue-500 py-1.5 transition" required min="0">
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
        </div>

        <!-- Sidebar Components -->
        <div class="space-y-6">
            <!-- Publish Box -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">System Execution</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center space-x-3 px-2">
                        <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-[11px] font-bold text-zinc-500 uppercase tracking-widest">Status:</span>
                        <select name="is_active" class="border-none bg-transparent p-0 text-[11px] font-black uppercase text-blue-600 focus:ring-0 cursor-pointer">
                            <option value="1" {{ $product->is_active ? 'selected' : '' }}>Published</option>
                            <option value="0" {{ !$product->is_active ? 'selected' : '' }}>Draft Archive</option>
                        </select>
                    </div>

                    <div class="flex items-center space-x-3 px-2">
                        <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z"></path></svg>
                        <label for="is_featured" class="text-[11px] font-bold text-zinc-500 uppercase tracking-widest cursor-pointer">Showcase Priority:</label>
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-zinc-300 rounded focus:ring-blue-500">
                    </div>

                    <div class="pt-4 border-t border-zinc-100 flex items-center justify-between">
                        <button type="submit" class="wp-btn-primary w-full py-4">
                            Propagate Changes
                        </button>
                    </div>
                </div>
            </div>

            <!-- Organization Box -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Network Clusters</h2>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <label for="category_id" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 font-black">Primary Cluster (Category)</label>
                        <select name="category_id" id="category_id" class="block w-full border-zinc-200 bg-zinc-50 text-xs font-bold focus:ring-blue-500 py-2.5 transition" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="age_group" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 font-black">Target Segment</label>
                        <select name="age_group" id="age_group" class="block w-full border-zinc-200 bg-zinc-50 text-xs font-bold focus:ring-blue-500 py-2.5 transition" required>
                            <option value="adult" {{ old('age_group', $product->age_group) == 'adult' ? 'selected' : '' }}>Adult Gear</option>
                            <option value="kid" {{ old('age_group', $product->age_group) == 'kid' ? 'selected' : '' }}>Kid Gear</option>
                            <option value="baby" {{ old('age_group', $product->age_group) == 'baby' ? 'selected' : '' }}>Infant Gear</option>
                        </select>
                    </div>

                    <div>
                        <label for="gender" class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 font-black">Gender Vector</label>
                        <select name="gender" id="gender" class="block w-full border-zinc-200 bg-zinc-50 text-xs font-bold focus:ring-blue-500 py-2.5 transition" required>
                            <option value="unisex" {{ old('gender', $product->gender) == 'unisex' ? 'selected' : '' }}>Unisex Standard</option>
                            <option value="male" {{ old('gender', $product->gender) == 'male' ? 'selected' : '' }}>Male Focus</option>
                            <option value="female" {{ old('gender', $product->gender) == 'female' ? 'selected' : '' }}>Female Focus</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Image Asset Box -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Asset Integration</h2>
                </div>
                <div class="p-6 space-y-6 text-center">
                    <div class="grid grid-cols-3 gap-3">
                        @foreach($product->images as $image)
                            <div class="aspect-square border border-zinc-100 bg-zinc-50 overflow-hidden relative group">
                                <img src="{{ asset('storage/' . $image->image_path) }}" class="w-full h-full object-cover grayscale hover:grayscale-0 transition">
                            </div>
                        @endforeach
                        <div class="aspect-square border-2 border-dashed border-zinc-200 flex items-center justify-center hover:border-blue-400 transition cursor-pointer relative group">
                            <svg class="w-4 h-4 text-zinc-200 group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            <input type="file" name="images[]" multiple class="absolute inset-0 opacity-0 cursor-pointer">
                        </div>
                    </div>
                    <p class="text-[9px] font-black uppercase tracking-widest text-zinc-300">Master asset is pinned to root.</p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
