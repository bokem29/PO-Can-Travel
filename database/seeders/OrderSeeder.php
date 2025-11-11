<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Skip if already has orders
        if (Order::count() > 0) {
            return;
        }

        Order::create([
            'user_id' => 2, // Byan
            'schedule_id' => 1, // Jadwal bus 1
            'order_code' => 'ORD-' . strtoupper(uniqid()),
            'total_price' => 250000.00,
            'status' => 'paid',
            'order_date' => Carbon::now(),
        ]);
    }
}
