<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl">
                    🎫 Detail Tiket
                </h2>
                <p class="mt-1 text-sm text-primary-100">{{ $order->order_code }}</p>
            </div>
            <a href="{{ route('orders.index') }}" class="text-white hover:text-primary-100 transition text-sm flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- E-Ticket Card -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <!-- Status Banner -->
                @php
                    $statusConfig = match($order->status) {
                        'paid' => ['bg' => 'bg-gradient-to-r from-green-500 to-green-600', 'icon' => '✓', 'label' => 'Pembayaran Berhasil'],
                        'cancelled' => ['bg' => 'bg-gradient-to-r from-red-500 to-red-600', 'icon' => '✗', 'label' => 'Pesanan Dibatalkan'],
                        default => ['bg' => 'bg-gradient-to-r from-yellow-500 to-yellow-600', 'icon' => '⏱', 'label' => 'Menunggu Pembayaran']
                    };
                @endphp
                <div class="{{ $statusConfig['bg'] }} px-6 py-4">
                    <div class="flex items-center justify-center gap-2 text-white">
                        <span class="text-2xl">{{ $statusConfig['icon'] }}</span>
                        <span class="font-bold text-lg">{{ $statusConfig['label'] }}</span>
                    </div>
                </div>

                <!-- Ticket Header -->
                <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-6">
                    <div class="flex items-center justify-between text-white">
                        <div>
                            <p class="text-sm opacity-90">Kode Pesanan</p>
                            <h3 class="text-2xl font-bold font-mono">{{ $order->order_code }}</h3>
                        </div>
                        <div class="text-right">
                            <p class="text-sm opacity-90">Tanggal Pesan</p>
                            <p class="text-lg font-semibold">{{ optional($order->order_date)->format('d M Y') }}</p>
                            <p class="text-sm">{{ optional($order->order_date)->format('H:i') }} WIB</p>
                        </div>
                    </div>
                </div>

                <!-- Route Info -->
                <div class="px-8 py-6 bg-gradient-to-b from-primary-50 to-white">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 mb-1">Dari</p>
                            <h4 class="text-3xl font-bold text-gray-800">{{ optional($order->schedule->route)->origin }}</h4>
                        </div>
                        <div class="mx-8">
                            <div class="flex items-center gap-2">
                                <div class="h-px w-16 bg-primary-600"></div>
                                <div class="bg-primary-600 text-white p-3 rounded-full">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                                    </svg>
                                </div>
                                <div class="h-px w-16 bg-primary-600"></div>
                            </div>
                        </div>
                        <div class="flex-1 text-right">
                            <p class="text-xs text-gray-500 mb-1">Ke</p>
                            <h4 class="text-3xl font-bold text-gray-800">{{ optional($order->schedule->route)->destination }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Schedule Details -->
                <div class="px-8 py-6 border-t border-dashed border-gray-300">
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="text-center p-4 bg-primary-50 rounded-lg">
                            <div class="text-primary-600 mb-2">
                                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <p class="text-xs text-gray-500 mb-1">Tanggal Berangkat</p>
                            <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($order->schedule->departure_time)->format('d M Y') }}</p>
                        </div>
                        <div class="text-center p-4 bg-primary-50 rounded-lg">
                            <div class="text-primary-600 mb-2">
                                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-xs text-gray-500 mb-1">Jam Berangkat</p>
                            <p class="font-bold text-gray-800 text-xl">{{ \Carbon\Carbon::parse($order->schedule->departure_time)->format('H:i') }} WIB</p>
                        </div>
                        <div class="text-center p-4 bg-primary-50 rounded-lg">
                            <div class="text-primary-600 mb-2">
                                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                </svg>
                            </div>
                            <p class="text-xs text-gray-500 mb-1">Bus</p>
                            <p class="font-bold text-gray-800">{{ optional($order->schedule->bus)->name }}</p>
                            <p class="text-xs text-gray-600">{{ ucfirst(optional($order->schedule->bus)->type) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Bus Company -->
                <div class="px-8 py-4 bg-gray-50 border-t border-b border-dashed border-gray-300">
                    <div class="flex items-center justify-center gap-2 text-gray-700">
                        <svg class="w-5 h-5 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd" />
                        </svg>
                        <span class="font-semibold">{{ optional($order->schedule->bus->company)->name }}</span>
                    </div>
                </div>

                <!-- Passengers -->
                <div class="px-8 py-6">
                    <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Data Penumpang
                    </h4>
                    <div class="space-y-3">
                        @foreach ($order->details as $index => $detail)
                            <div class="bg-primary-50 rounded-lg p-4 border-l-4 border-primary-600">
                                <div class="grid md:grid-cols-3 gap-4">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Nama Penumpang</p>
                                        <p class="font-bold text-gray-800">{{ $detail->passenger_name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Nomor KTP</p>
                                        <p class="font-mono text-gray-700">{{ $detail->passenger_id_card }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Nomor Kursi</p>
                                        <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary-600 text-white rounded-lg font-bold">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                            </svg>
                                            {{ optional($detail->seat)->seat_number }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="px-8 py-6 bg-gray-50 border-t border-dashed border-gray-300">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-gray-600">Harga per Tiket</span>
                        <span class="text-gray-800">Rp {{ number_format($order->schedule->price ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-gray-600">Jumlah Penumpang</span>
                        <span class="text-gray-800">{{ $order->details->count() }} orang</span>
                    </div>
                    <div class="border-t border-gray-300 my-3"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-gray-800">Total Pembayaran</span>
                        <span class="text-2xl font-bold text-primary-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="px-8 py-6 bg-white border-t">
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ route('orders.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-semibold transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Riwayat Pesanan
                        </a>
                        <a href="{{ route('schedules.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-lg hover:from-primary-700 hover:to-primary-800 font-semibold shadow-lg hover:shadow-xl transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Pesan Tiket Lagi
                        </a>
                    </div>
                </div>

                <!-- Footer Note -->
                <div class="px-8 py-4 bg-primary-50 text-center text-sm text-gray-600">
                    <p class="flex items-center justify-center gap-1">
                        <svg class="w-4 h-4 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                        Simpan e-ticket ini untuk ditunjukkan saat keberangkatan
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
