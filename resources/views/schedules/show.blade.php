<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl">
            🎫 Pemesanan Tiket Bus
        </h2>
        <p class="mt-1 text-sm text-primary-100">Isi data penumpang dan pilih kursi Anda</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-5 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <!-- Bus Info Card -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-primary-600 to-primary-700 p-5">
                            <div class="flex items-center justify-between text-white">
                                <div>
                                    <h3 class="font-bold text-lg">{{ optional($schedule->bus)->name }}</h3>
                                    <p class="text-primary-100 text-sm">{{ optional($schedule->bus->company)->name }}</p>
                                </div>
                                <span class="px-3 py-1 bg-white/20 rounded-full text-xs font-semibold">{{ ucfirst(optional($schedule->bus)->type) }}</span>
                            </div>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Route -->
                            <div class="flex items-center gap-3 pb-4 border-b">
                                <div class="flex-1">
                                    <p class="text-xs text-gray-500 mb-1">Dari</p>
                                    <p class="font-bold text-lg text-gray-800">{{ optional($schedule->route)->origin }}</p>
                                </div>
                                <div class="text-primary-600">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                                <div class="flex-1 text-right">
                                    <p class="text-xs text-gray-500 mb-1">Ke</p>
                                    <p class="font-bold text-lg text-gray-800">{{ optional($schedule->route)->destination }}</p>
                                </div>
                            </div>

                            <!-- Details Grid -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-primary-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-xs text-gray-500">Berangkat</p>
                                        <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}</p>
                                        <p class="text-xs text-gray-600">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-primary-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-xs text-gray-500">Harga</p>
                                        <p class="font-bold text-xl text-primary-600">Rp {{ number_format($schedule->price ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Seat Legend -->
                    <div class="bg-white rounded-xl shadow-lg p-5">
                        <h4 class="font-bold text-gray-800 mb-3">Keterangan Kursi</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-green-100 border-2 border-green-500 rounded flex items-center justify-center text-xs font-bold text-green-700">A1</div>
                                <span class="text-gray-700">Tersedia</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-gray-200 border-2 border-gray-400 rounded flex items-center justify-center text-xs font-bold text-gray-500">A2</div>
                                <span class="text-gray-700">Terisi</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Form  -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-5 flex items-center gap-2">
                            <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Form Pemesanan Tiket
                        </h3>

                        @if ($errors->any())
                            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg">
                                <div class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-red-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-red-800 mb-1">Terjadi Kesalahan</h4>
                                        <ul class="list-disc pl-5 space-y-1 text-sm text-red-700">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('orders.store') }}" method="POST" class="space-y-6">
                            @csrf
                            <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                            <!-- Passenger Name -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2" for="passenger_name">
                                    👤 Nama Lengkap Penumpang
                                </label>
                                <input 
                                    id="passenger_name" 
                                    name="passengers[0][name]" 
                                    type="text" 
                                    value="{{ old('passengers.0.name') }}" 
                                    required 
                                    class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition" 
                                    placeholder="Contoh: Budi Santoso"
                                />
                            </div>

                            <!-- ID Card -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2" for="passenger_id">
                                    🪪 Nomor KTP (NIK)
                                </label>
                                <input 
                                    id="passenger_id" 
                                    name="passengers[0][id_card]" 
                                    type="text" 
                                    value="{{ old('passengers.0.id_card') }}" 
                                    required 
                                    pattern="\d{16}" 
                                    maxlength="16" 
                                    class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition font-mono" 
                                    placeholder="1234567890123456"
                                />
                                <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                    Masukkan 16 digit NIK sesuai KTP
                                </p>
                            </div>

                            <!-- Seat Selection -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    💺 Pilih Kursi
                                </label>
                                
                                <!-- Seat Grid Visual -->
                                <div class="bg-gray-50 rounded-lg p-4 mb-3">
                                    <div class="grid grid-cols-5 gap-2 max-w-md mx-auto">
                                        @php
                                            $seats = $schedule->bus->seats ?? collect();
                                        @endphp
                                        @foreach($seats as $seat)
                                            <label class="cursor-pointer">
                                                <input 
                                                    type="radio" 
                                                    name="passengers[0][seat_id]" 
                                                    value="{{ $seat->id }}" 
                                                    required 
                                                    class="peer hidden"
                                                    @disabled(!$seat->is_available)
                                                    @checked(old('passengers.0.seat_id') == $seat->id)
                                                />
                                                <div class="w-full h-10 rounded border-2 flex items-center justify-center text-xs font-bold transition-all
                                                    {{ $seat->is_available 
                                                        ? 'bg-green-50 border-green-400 text-green-700 hover:bg-green-100 peer-checked:bg-primary-600 peer-checked:border-primary-600 peer-checked:text-white peer-checked:scale-110' 
                                                        : 'bg-gray-200 border-gray-400 text-gray-500 cursor-not-allowed' 
                                                    }}">
                                                    {{ $seat->seat_number }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Dropdown fallback -->
                                <select id="seat_id_select" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition hidden">
                                    <option value="" disabled selected>Pilih kursi tersedia</option>
                                    @foreach(($schedule->bus->seats ?? collect())->where('is_available', true) as $seat)
                                        <option value="{{ $seat->id }}" @selected(old('passengers.0.seat_id') == $seat->id)>
                                            Kursi {{ $seat->seat_number }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-4 border-t">
                                <button type="submit" class="w-full px-6 py-4 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-lg hover:from-primary-700 hover:to-primary-800 font-bold text-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Pesan Tiket Sekarang
                                </button>
                                <p class="mt-3 text-center text-sm text-gray-500">Anda akan diarahkan ke halaman konfirmasi</p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
