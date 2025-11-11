<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl">
            🚌 Jadwal Keberangkatan
        </h2>
        <p class="mt-1 text-sm text-primary-100">Pilih jadwal bus dan pesan tiket Anda</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Search Form -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center gap-2 mb-5">
                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <h3 class="text-lg font-bold text-gray-800">Cari Jadwal Bus</h3>
                </div>
                <form method="GET" action="{{ route('schedules.index') }}" class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">📍 Kota Asal</label>
                        <input type="text" name="origin" value="{{ request('origin') }}" placeholder="Contoh: Semarang" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">🎯 Kota Tujuan</label>
                        <input type="text" name="destination" value="{{ request('destination') }}" placeholder="Contoh: Jakarta" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-lg hover:from-primary-700 hover:to-primary-800 font-semibold shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                            Cari Jadwal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Schedules Cards -->
            @if($schedules->isEmpty())
                <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                    <div class="text-6xl mb-4">🔍</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak Ada Jadwal Ditemukan</h3>
                    <p class="text-gray-600 mb-4">Coba ubah kata kunci pencarian Anda</p>
                    <a href="{{ route('schedules.index') }}" class="inline-block px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">Lihat Semua Jadwal</a>
                </div>
            @else
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($schedules as $schedule)
                        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden group">
                            <!-- Card Header -->
                            <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-4">
                                <div class="flex items-center justify-between text-white">
                                    <div>
                                        <p class="text-xs font-medium opacity-90">{{ optional($schedule->bus->company)->name }}</p>
                                        <h3 class="text-lg font-bold">{{ optional($schedule->bus)->name }}</h3>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-semibold">{{ ucfirst(optional($schedule->bus)->type) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="p-5 space-y-3">
                                <!-- Route -->
                                <div class="flex items-center gap-3">
                                    <div class="flex-1">
                                        <p class="text-xs text-gray-500">Dari</p>
                                        <p class="font-bold text-gray-800">{{ optional($schedule->route)->origin }}</p>
                                    </div>
                                    <div class="text-primary-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 text-right">
                                        <p class="text-xs text-gray-500">Ke</p>
                                        <p class="font-bold text-gray-800">{{ optional($schedule->route)->destination }}</p>
                                    </div>
                                </div>

                                <!-- Time -->
                                <div class="flex items-center gap-2 text-gray-700">
                                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="font-semibold">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}</span>
                                    <span class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y') }}</span>
                                </div>

                                <!-- Price -->
                                <div class="pt-3 border-t border-gray-100">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-xs text-gray-500">Harga Tiket</p>
                                            <p class="text-2xl font-bold text-primary-600">Rp {{ number_format($schedule->price ?? 0, 0, ',', '.') }}</p>
                                        </div>
                                        <a href="{{ route('schedules.show', $schedule->id) }}" class="px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-lg hover:from-primary-700 hover:to-primary-800 font-semibold shadow-md hover:shadow-lg transition transform group-hover:scale-105">
                                            Pesan →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
