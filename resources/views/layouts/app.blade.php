<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect"/>
    <link as="style" href="https://fonts.googleapis.com/css2?display=swap&family=Public+Sans:wght@400;500;700;900" onload="this.rel='stylesheet'" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <style>
        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24;
        }
    </style>
    
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            primary: '#4CAF50',
                            'primary-dark': '#388E3C',
                            'background-light': '#F1F8E9',
                            'background-dark': '#1B261A',
                            'text-light': '#333333',
                            'text-dark': '#E0E0E0',
                            'accent-brown': '#795548',
                        },
                        fontFamily: {
                            display: ['Public Sans'],
                        },
                        borderRadius: {
                            DEFAULT: '0.25rem',
                            lg: '0.5rem',
                            xl: '0.75rem',
                            full: '9999px',
                        },
                    },
                },
            };
        </script>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css'])
        @else
            {{-- Vite manifest not found. In local/dev you can run `npm run dev` or `npm run build` to generate assets. --}}
        @endif
    
    <title>@yield('title', 'AgriLink - Connecting Farmers and Buyers')</title>
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon"/>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-text-light dark:text-text-dark transition-colors duration-300">
    <div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
        <div class="layout-container flex h-full grow flex-col">
            @include('layouts.header')
            
            <main class="flex-1">
                @yield('content')
            </main>
            
            @include('layouts.footer')
        </div>
    </div>
    
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/js/app.js'])
    @else
        {{-- Vite manifest not found. In local/dev you can run `npm run dev` or `npm run build` to generate assets. --}}
    @endif
    @stack('scripts')
</body>
</html>