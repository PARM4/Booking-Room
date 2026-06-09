<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        
        <div x-data="{ mobileSidebarOpen: false }" class="h-screen flex overflow-hidden bg-gray-100">
    
    @include('layouts.sidebar') 

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <header class="flex-shrink-0 z-20">
            @include('layouts.navigation')
        </header>
        
        <main class="flex-1 overflow-y-auto p-4 md:p-6">
            {{ $slot }}
        </main>
    </div>
</div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>
</html>