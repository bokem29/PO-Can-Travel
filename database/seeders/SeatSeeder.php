<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seat;

class SeatSeeder extends Seeder
{
    public function run(): void
    {
        // Kursi untuk bus 1
        for ($i = 1; $i <= 30; $i++) {
            Seat::updateOrCreate(
                [
                    'bus_id' => 1,
                    'seat_number' => 'A' . $i,
                ],
                ['is_available' => true]
            );
        }

        // Kursi untuk bus 2
        for ($i = 1; $i <= 25; $i++) {
            Seat::updateOrCreate(
                [
                    'bus_id' => 2,
                    'seat_number' => 'B' . $i,
                ],
                ['is_available' => true]
            );
        }
    }
}
