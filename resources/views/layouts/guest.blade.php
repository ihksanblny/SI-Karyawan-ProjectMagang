<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="relative min-h-screen flex flex-col justify-center items-center pt-6 sm:pt-0 bg-gray-900">
        
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=2070&auto=format&fit=crop" 
                 alt="Background" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
        </div>
        
        <div class="relative z-10 w-full flex flex-col items-center px-4">
            
            <div>
                <a href="/" class="flex flex-col items-center group">
                    <h1 class="text-3xl font-bold text-white transition-transform group-hover:scale-105">
                        PT <span class="text-red-500">RENO ABIRAMA SAKTI</span>
                    </h1>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-8 px-6 py-8 bg-gray-800/50 backdrop-blur-lg shadow-2xl overflow-hidden sm:rounded-2xl border border-gray-700">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>