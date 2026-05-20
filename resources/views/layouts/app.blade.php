<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BeanBelt | @yield('title', 'Coffee Shop')</title>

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

    <!-- Leaflet CSS (for map pages) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        :root {
            --color-primary:    #C49A2A;
            --color-dark:       #3B2F2F;
            --color-surface:    #5C4A32;
            --color-bg:         #F5F0E8;
            --color-text:       #1A1A1A;
            --color-text-muted: #7A6A5A;
            --color-success:    #4CAF77;
            --color-white:      #FFFFFF;
        }

        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }

        body {
            background-color: #D6D0C8;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        ::-webkit-scrollbar-track {
            background: #F5F0E8;
        }
        ::-webkit-scrollbar-thumb {
            background: #C49A2A;
            border-radius: 2px;
        }

        /* Hide scrollbar for horizontal scroll sections */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Smooth transitions */
        .transition-default {
            transition: all 0.2s ease-in-out;
        }

        /* Leaflet map z-index fix */
        .leaflet-container {
            z-index: 1;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-[#D6D0C8] min-h-screen">

    <!-- Mobile-first app wrapper: max 390px, centered -->
    <div class="mx-auto max-w-[390px] bg-[#F5F0E8] min-h-screen relative {{ auth()->check() ? 'pb-20' : '' }}">

        @yield('content')

        @auth
            @include('components.navbar-bottom')
        @endauth

    </div>

    @stack('scripts')
</body>
</html>
