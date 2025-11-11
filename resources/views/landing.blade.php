<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PO CAN Travel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gradient-to-b from-primary-50 to-white text-gray-800" style="font-family: 'Manrope', sans-serif;">
    <header class="relative overflow-hidden">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="h-9 w-9 rounded-lg bg-primary-600 flex items-center justify-center text-white font-bold">PO</div>
                <span class="font-semibold">PO CAN Travel</span>
            </div>
            <div class="hidden sm:flex items-center space-x-6">
                <a href="{{ route('schedules.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Jadwal</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Pesanan</a>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-md bg-primary-600 text-white text-sm font-medium hover:bg-primary-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Login</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-md bg-primary-600 text-white text-sm font-medium hover:bg-primary-700">Daftar</a>
                @endauth
            </div>
        </nav>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-24 grid lg:grid-cols-2 gap-10 items-center">
            <div>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-primary-700 leading-tight">Pesan Tiket Bus dengan Cepat dan Nyaman</h1>
                <p class="mt-4 text-gray-600 text-lg">Cari, pilih, dan pesan tiket bus hanya dalam hitungan menit. Desain modern, pengalaman mulus.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('schedules.index') }}" class="inline-flex items-center px-6 py-3 rounded-lg bg-primary-600 text-white font-semibold shadow hover:bg-primary-700">Mulai Pesan</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 rounded-lg border border-primary-200 text-primary-700 font-semibold hover:bg-primary-50">Buat Akun</a>
                </div>
                <div class="mt-8 flex items-center space-x-6 text-sm text-gray-500">
                    <div class="flex items-center space-x-2">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        <span>Transaksi Aman</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        <span>Jadwal Terverifikasi</span>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-6 bg-primary-100 rounded-3xl blur-2xl"></div>
                <img alt="Bus Illustration" class="relative rounded-2xl shadow-xl ring-1 ring-primary-100" src="https://images.unsplash.com/photo-1529074963764-98f45c47344b?q=80&w=1600&auto=format&fit=crop" />
            </div>
        </div>
    </header>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-3 gap-6">
            <div class="p-6 bg-white rounded-xl shadow-sm border border-primary-50">
                <div class="h-10 w-10 rounded-lg bg-primary-600 text-white flex items-center justify-center mb-4">1</div>
                <h3 class="font-semibold text-lg">Cari Jadwal</h3>
                <p class="text-gray-600 mt-2">Lihat rute, jam berangkat, dan harga tiket.</p>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-sm border border-primary-50">
                <div class="h-10 w-10 rounded-lg bg-primary-600 text-white flex items-center justify-center mb-4">2</div>
                <h3 class="font-semibold text-lg">Pilih Kursi</h3>
                <p class="text-gray-600 mt-2">Pilih kursi yang masih tersedia sesuai keinginan.</p>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-sm border border-primary-50">
                <div class="h-10 w-10 rounded-lg bg-primary-600 text-white flex items-center justify-center mb-4">3</div>
                <h3 class="font-semibold text-lg">Pesan Tiket</h3>
                <p class="text-gray-600 mt-2">Isi data penumpang dan konfirmasi pesanan.</p>
            </div>
        </div>
    </section>

    <footer class="py-10 border-t border-primary-100 text-center text-sm text-gray-500">
        © {{ date('Y') }} PO CAN Travel. All rights reserved.
    </footer>
</body>
</html>
