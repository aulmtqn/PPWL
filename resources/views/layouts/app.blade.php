<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel')) - Portofolio PPWL</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-100">
        <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

        <div class="min-h-screen flex flex-col bg-gray-100">
            <header class="bg-white border-b border-gray-200">
                @include('layouts.navigation')

                @isset($header)
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8 border-t border-gray-100">
                        {{ $header }}
                    </div>
                @endisset
            </header>

            <main id="main-content" tabindex="-1" class="flex-1">
                @yield('content')
                {{ $slot ?? '' }}
            </main>

            <footer class="bg-white border-t border-gray-200 mt-12">
                <div class="max-w-7xl mx-auto py-3 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-sm text-gray-700">
                    <span>Portofolio Praktikum Pemrograman Web Lanjut</span>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('home') }}" class="inline-flex items-center min-h-[44px] text-blue-700 hover:text-blue-800 active:text-blue-900 underline underline-offset-2">Home</a>
                        <a href="{{ route('about') }}" class="inline-flex items-center min-h-[44px] text-blue-700 hover:text-blue-800 active:text-blue-900 underline underline-offset-2">Tentang Saya</a>
                        <a href="{{ route('projects') }}" class="inline-flex items-center min-h-[44px] text-blue-700 hover:text-blue-800 active:text-blue-900 underline underline-offset-2">Daftar Project Publik</a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center min-h-[44px] text-blue-700 hover:text-blue-800 active:text-blue-900 underline underline-offset-2">Hubungi Saya</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
