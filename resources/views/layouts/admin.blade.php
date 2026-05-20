<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BeanBelt Admin | @yield('title', 'Dashboard')</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#C49A2A',
                        dark: '#3B2F2F',
                        surface: '#5C4A32',
                        bg: '#F5F0E8',
                        'text-muted': '#7A6A5A',
                        success: '#4CAF77',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Leaflet (for store map management) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen" x-data="{ sidebarOpen: false }">

    <!-- Top Header -->
    <header class="bg-[#3B2F2F] text-white fixed top-0 left-0 right-0 z-50 h-16 flex items-center px-4 shadow-lg">
        <!-- Mobile hamburger -->
        <button
            class="lg:hidden mr-4 text-white focus:outline-none"
            @click="sidebarOpen = !sidebarOpen"
            aria-label="Toggle menu"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Brand -->
        <div class="flex items-center gap-2 flex-1">
            <div class="w-8 h-8 bg-[#C49A2A] rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M2 21v-2h2V5c0-.55.196-1.02.588-1.413A1.926 1.926 0 0 1 6 3h12c.55 0 1.02.196 1.413.588C19.804 3.98 20 4.45 20 5v14h2v2H2zm4-2h12V5H6v14zm2-2h3v-5H8v5zm5 0h3v-5h-3v5zM8 9h3V7H8v2zm5 0h3V7h-3v2z"/>
                </svg>
            </div>
            <span class="font-bold text-lg tracking-wide">BeanBelt <span class="text-[#C49A2A]">Admin</span></span>
        </div>

        <!-- User info -->
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <div class="text-sm font-medium">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="text-xs text-[#C49A2A]">Admin</div>
            </div>
            <div class="w-9 h-9 bg-[#C49A2A] rounded-full flex items-center justify-center text-white font-bold text-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <form action="/logout" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-white transition-colors ml-2" title="Logout">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <div class="flex pt-16 min-h-screen">

        <!-- Sidebar Overlay (mobile) -->
        <div
            class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
            x-show="sidebarOpen"
            x-transition:enter="transition-opacity ease-linear duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            style="display: none;"
        ></div>

        <!-- Sidebar -->
        <aside
            class="fixed top-16 bottom-0 left-0 z-40 w-64 bg-[#3B2F2F] text-white flex flex-col shadow-xl
                   transform transition-transform duration-200 ease-in-out
                   lg:translate-x-0 lg:static lg:z-auto lg:flex"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            x-cloak
        >
            <nav class="flex-1 py-6 px-3 space-y-1 overflow-y-auto">

                @php
                    $navItems = [
                        ['route' => '/admin',            'label' => 'Dashboard',   'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['route' => '/admin/products',   'label' => 'Products',    'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        ['route' => '/admin/categories', 'label' => 'Categories',  'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                        ['route' => '/admin/stores',     'label' => 'Stores',      'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['route' => '/admin/orders',     'label' => 'Orders',      'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                        ['route' => '/admin/promotions', 'label' => 'Promotions',  'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                        ['route' => '/admin/users',      'label' => 'Users',       'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @php
                        $isActive = request()->is(ltrim($item['route'], '/')) || request()->is(ltrim($item['route'], '/') . '/*');
                        if ($item['route'] === '/admin') {
                            $isActive = request()->is('admin') || request()->routeIs('admin.dashboard');
                        }
                    @endphp
                    <a href="{{ $item['route'] }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-150
                              {{ $isActive
                                  ? 'bg-[#C49A2A] text-white shadow-md'
                                  : 'text-gray-300 hover:bg-[#5C4A32] hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-[#5C4A32]">
                <div class="text-xs text-gray-500 text-center">BeanBelt v1.0</div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-0 min-w-0 overflow-x-hidden">
            <div class="p-6 max-w-7xl mx-auto">

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center gap-2"
                         x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ session('success') }}
                        <button @click="show = false" class="ml-auto text-green-500 hover:text-green-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2"
                         x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
