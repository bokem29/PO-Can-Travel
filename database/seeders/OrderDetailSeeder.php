<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderDetail;

class OrderDetailSeeder extends Seeder
{
    public function run(): void
    {
        // Skip if already has order details
        if (OrderDetail::count() > 0) {
            return;
        }

        OrderDetail::create([
            'order_id' => 1,
            'seat_id' => 1,
            'passenger_name' => 'Byan',
            'passenger_id_card' => '1234567890123456',
        ]);
    }
}
