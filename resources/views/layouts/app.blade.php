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
    <body class="font-sans antialiased text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-slate-900 transition-colors duration-300 selection:bg-indigo-500 selection:text-white">
        <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-900 dark:to-slate-800 flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white/70 dark:bg-slate-800/70 backdrop-blur-md shadow-sm border-b border-gray-200 dark:border-slate-700/50 sticky top-0 z-30 transition-all duration-300">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 hover:transform hover:translate-x-1 transition-transform duration-300">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-grow w-full max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 transition-all duration-500">
                <div class="bg-white dark:bg-slate-800/90 shadow-lg hover:shadow-2xl hover:shadow-indigo-500/10 rounded-2xl border border-gray-100 dark:border-slate-700/50 transition-all duration-300 p-6 sm:p-8 overflow-hidden">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
