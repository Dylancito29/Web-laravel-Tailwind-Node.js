<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="relative min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-900 selection:bg-purple-500 selection:text-white overflow-hidden">
            
            <!-- Blurred Background Shapes -->
            <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-[128px] opacity-60 animate-blob"></div>
            <div class="absolute top-[20%] right-[-10%] w-96 h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-[128px] opacity-60 animate-blob animation-delay-2000"></div>
            <div class="absolute bottom-[-10%] left-[20%] w-96 h-96 bg-pink-600 rounded-full mix-blend-multiply filter blur-[128px] opacity-60 animate-blob animation-delay-4000"></div>

            <div class="relative z-10 w-full sm:max-w-lg mt-6 px-10 py-10 bg-white/10 dark:bg-gray-900/40 backdrop-blur-2xl shadow-[0_8px_32px_0_rgba(0,0,0,0.3)] border border-white/20 dark:border-white/10 overflow-hidden sm:rounded-3xl">
                <div class="flex justify-center mb-8">
                    <a href="/" class="transition-transform duration-300 hover:scale-110">
                        <x-application-logo class="w-24 h-24 fill-current text-white drop-shadow-[0_0_15px_rgba(255,255,255,0.5)]" />
                    </a>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
