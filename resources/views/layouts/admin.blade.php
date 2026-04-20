<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'StoreHub Admin') }}</title>

    <!-- Global System Fonts for Maximum Clarity -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

    <!-- Dedicated Admin Entry Point -->
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#f0f0f1] text-[#1d2327]">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar: WordPress Classic Workstation -->
        <aside 
            class="fixed inset-y-0 left-0 z-50 w-52 bg-[#1d2327] transform lg:translate-x-0 lg:static lg:inset-0 transition-transform duration-200 ease-in-out border-r border-black/5"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex flex-col h-full">
                <!-- Site Identity Bar -->
                <div class="flex items-center justify-between h-11 px-4 bg-[#23282d] border-b border-black/20">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                        <svg class="w-4 h-4 text-zinc-400 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"></path></svg>
                        <span class="text-[13px] font-black uppercase tracking-tighter text-white">StoreHub</span>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-zinc-400 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Admin Navigation -->
                <nav class="flex-1 py-4 overflow-y-auto">
                    <div class="px-4 mb-3">
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-[#72777c]">Workspace</span>
                    </div>
                    
                    <div class="space-y-0.5">
                        <x-admin.nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="dashboard">
                            Dashboard
                        </x-admin.nav-link>
                        
                        <x-admin.nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" icon="category">
                            Categories
                        </x-admin.nav-link>

                        <x-admin.nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')" icon="product">
                            Products
                        </x-admin.nav-link>

                        <x-admin.nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')" icon="order">
                            Orders
                        </x-admin.nav-link>

                        <x-admin.nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.index')" icon="user">
                            Users
                        </x-admin.nav-link>
                    </div>
                </nav>

                <!-- Engine Status -->
                <div class="p-4 bg-black/10 border-t border-white/5">
                    <div class="flex items-center text-[10px] font-bold text-[#72777c] uppercase tracking-widest">
                        <span>Store Engine v2.1</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Workbench Wrapper -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Utility Bar -->
            <header class="h-11 bg-[#1d2327] border-b border-black/10 flex items-center justify-between px-4">
                <button @click="sidebarOpen = true" class="lg:hidden text-zinc-400 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <div class="flex items-center space-x-6 ml-auto">
                    <!-- Global Notification Placeholder -->
                    <div class="flex items-center space-x-3 text-zinc-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </div>

                    <!-- User Portal -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center text-[11px] font-bold text-white hover:text-[#72aee6] transition py-1">
                            <span class="mr-3">Howdy, {{ Auth::user()->name }}</span>
                            <div class="w-6 h-6 border-zinc-600 border overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=888&background=2c3338" alt="avatar" class="w-full h-full grayscale hover:grayscale-0 transition duration-300">
                            </div>
                        </button>
                        <div x-show="open" @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 mt-2 w-48 bg-[#2c3338] border border-black/20 shadow-2xl py-1 z-50 rounded-none">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-[11px] font-bold text-gray-200 hover:bg-[#2271b1] hover:text-white transition">Log Out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Ground Zero Workspace -->
            <main class="flex-1 overflow-y-auto p-10 bg-[#f0f0f1]">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
