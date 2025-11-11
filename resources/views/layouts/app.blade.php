<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PO Can Travel') }}</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-primary-50 via-white to-gray-50">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-gradient-to-r from-primary-600 to-primary-700 shadow-lg">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <div class="text-white">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="flex-grow">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="bg-gray-900 text-gray-300 mt-auto">
                <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                    <div class="grid md:grid-cols-3 gap-8">
                        <div>
                            <h3 class="text-white font-bold text-lg mb-3">PO CAN Travel</h3>
                            <p class="text-sm">Platform pemesanan tiket bus yang mudah, cepat, dan terpercaya.</p>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold mb-3">Menu</h4>
                            <ul class="space-y-2 text-sm">
                                <li><a href="{{ route('schedules.index') }}" class="hover:text-white transition">Jadwal Bus</a></li>
                                @auth
                                <li><a href="{{ route('orders.index') }}" class="hover:text-white transition">Riwayat Pesanan</a></li>
                                @endauth
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold mb-3">Kontak</h4>
                            <p class="text-sm">Email: info@pocantravel.com</p>
                            <p class="text-sm">Telp: 0800-123-4567</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-700 mt-6 pt-6 text-center text-sm">
                        <p>&copy; {{ date('Y') }} PO CAN Travel. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
