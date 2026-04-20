@extends('layouts.admin')

@section('content')
<div class="space-y-10">
    <!-- Screen Title -->
    <div class="flex items-center justify-between border-b pb-4 border-zinc-200">
        <h1 class="text-3xl font-normal text-zinc-900">Dashboard</h1>
        <div class="text-[10px] font-black uppercase tracking-widest text-zinc-400">
            Internal Engine Status: Online
        </div>
    </div>

    <!-- Stats Matrix: Ground Zero Clarity -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-0 border border-zinc-200 divide-x divide-zinc-200 bg-white">
        <!-- Products -->
        <div class="p-8 hover:bg-zinc-50 transition duration-150">
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-500 mb-2">Total Inventory</p>
            <div class="flex items-baseline space-x-2">
                <span class="text-4xl font-black text-zinc-900">{{ number_format($stats['products']) }}</span>
                <span class="text-xs font-bold text-zinc-400">Units</span>
            </div>
            <div class="mt-4 flex items-center text-[10px] font-bold text-blue-600 uppercase tracking-tighter">
                <a href="{{ route('admin.products.index') }}" class="hover:underline">View Catalog →</a>
            </div>
        </div>

        <!-- Orders -->
        <div class="p-8 hover:bg-zinc-50 transition duration-150">
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-500 mb-2">Total Sales</p>
            <div class="flex items-baseline space-x-2">
                <span class="text-4xl font-black text-zinc-900">{{ number_format($stats['orders']) }}</span>
                <span class="text-xs font-bold text-zinc-400">Orders</span>
            </div>
            <div class="mt-4 flex items-center text-[10px] font-bold text-emerald-600 uppercase tracking-tighter">
                <a href="{{ route('admin.orders.index') }}" class="hover:underline">Manage Queue →</a>
            </div>
        </div>

        <!-- Users -->
        <div class="p-8 hover:bg-zinc-50 transition duration-150">
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-500 mb-2">Registrations</p>
            <div class="flex items-baseline space-x-2">
                <span class="text-4xl font-black text-zinc-900">{{ number_format($stats['users']) }}</span>
                <span class="text-xs font-bold text-zinc-400">Users</span>
            </div>
            <div class="mt-4 flex items-center text-[10px] font-bold text-zinc-500 uppercase tracking-tighter">
                <span class="italic">Platform Audience</span>
            </div>
        </div>

        <!-- Revenue -->
        <div class="p-8 hover:bg-zinc-50 transition duration-150">
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-500 mb-2">Total Yield</p>
            <div class="flex items-baseline space-x-2">
                <span class="text-3xl font-black text-zinc-900">{{ number_format($stats['revenue'], 0) }}</span>
                <span class="text-xs font-black text-zinc-800">DZD</span>
            </div>
            <div class="mt-4 w-full bg-zinc-100 h-1.5 overflow-hidden">
                <div class="bg-blue-600 h-full" style="width: {{ min(100, ($stats['revenue'] / 1000000) * 100) }}%"></div>
            </div>
        </div>
    </div>

    <!-- Details Layer -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- System At A Glance -->
        <div class="lg:col-span-2 bg-white border border-zinc-200">
            <div class="px-6 py-3 border-b border-zinc-200 bg-zinc-50">
                <h2 class="text-[11px] font-black uppercase tracking-widest text-zinc-800">Storehub | System Information</h2>
            </div>
            <div class="p-8">
                 <div class="grid grid-cols-2 gap-12">
                    <div class="space-y-6">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-1">Products Published</p>
                            <p class="text-sm font-bold text-zinc-800">{{ $stats['products'] }} items in stock</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-1">Categories Organized</p>
                            <p class="text-sm font-bold text-zinc-800">{{ $stats['categories'] }} active groups</p>
                        </div>
                    </div>
                    <div class="space-y-6 border-l border-zinc-100 pl-12">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-1">Platform Kernel</p>
                            <p class="text-sm font-black text-blue-600">v2.1 Stable</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-1">Server Runtime</p>
                            <p class="text-xs font-bold text-zinc-600">PHP {{ phpversion() }} / Laravel {{ app()->version() }}</p>
                        </div>
                    </div>
                 </div>
            </div>
        </div>

        <!-- Security & Pulse -->
        <div class="bg-[#1d2327] border border-black shadow-xl">
            <div class="px-6 py-3 border-b border-white/5 bg-white/5">
                <h2 class="text-[11px] font-black uppercase tracking-widest text-white">Security Pulse</h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black text-zinc-500 uppercase tracking-[0.2em]">Environment</span>
                    <span class="px-3 py-1 text-[9px] font-black uppercase bg-blue-600 text-white tracking-widest">{{ app()->environment() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black text-zinc-500 uppercase tracking-[0.2em]">Caching</span>
                    <span class="px-3 py-1 text-[9px] font-black uppercase bg-emerald-600 text-white tracking-widest">Active</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black text-zinc-500 uppercase tracking-[0.2em]">SSL Engine</span>
                    <span class="px-3 py-1 text-[9px] font-black uppercase bg-zinc-700 text-white tracking-widest">Enforced</span>
                </div>
                <div class="pt-6 border-t border-white/10 mt-6">
                    <div class="text-[9px] text-zinc-500 font-bold italic">
                        Everything is running optimally.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
