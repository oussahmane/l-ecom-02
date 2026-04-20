<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'StoreHub') | Modern Algerian Store</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased text-zinc-800">
    
    <!-- Top Bar: Trust Indicators -->
    <div class="bg-black text-white py-2.5 text-center">
        <p class="text-[9px] font-bold uppercase tracking-[0.25em]">Cash on Delivery Available &middot; Nationwide Shipping in Algeria</p>
    </div>

    <!-- Modular Header Component -->
    @include('partials.header')

    <!-- Main Dynamic Content -->
    <main>
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="max-w-[1240px] mx-auto px-6 mt-8">
                <div class="bg-black text-white p-6 flex justify-between items-center transition-all duration-500">
                    <div class="flex items-center gap-4">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-xs font-bold uppercase tracking-widest">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-zinc-400 hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Modular Footer Component -->
    @include('partials.footer')

</body>
</html>
