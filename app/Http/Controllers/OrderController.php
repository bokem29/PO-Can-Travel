<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        // Ambil semua pesanan milik user yang sedang login
        $orders = Order::with('schedule.route', 'schedule.bus.company')
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with([
            'schedule.route',
            'schedule.bus.company',
            'details.seat'
        ])->where('user_id', Auth::id())
          ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'passengers' => 'required|array|min:1',
            'passengers.*.seat_id' => 'required|exists:seats,id',
            'passengers.*.name' => 'required|string|max:255',
            'passengers.*.id_card' => 'required|digits:16',
        ]);

        $schedule = \App\Models\Schedule::findOrFail($request->schedule_id);
        $totalPrice = count($request->passengers) * $schedule->price;

        // Buat order baru
        $order = Order::create([
            'user_id' => Auth::id(),
            'schedule_id' => $schedule->id,
            'order_code' => 'ORD-' . strtoupper(Str::random(6)),
            'total_price' => $totalPrice,
            'status' => 'pending',
            'order_date' => now(),
        ]);

        // Simpan detail penumpang dan ubah status kursi
        foreach ($request->passengers as $p) {
            OrderDetail::create([
                'order_id' => $order->id,
                'seat_id' => $p['seat_id'],
                'passenger_name' => $p['name'],
                'passenger_id_card' => $p['id_card'],
            ]);

            Seat::where('id', $p['seat_id'])->update(['is_available' => false]);
        }

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat!');
    }
}
