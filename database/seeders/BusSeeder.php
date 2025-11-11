<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;

class BusSeeder extends Seeder
{
    public function run(): void
    {
        Bus::updateOrCreate(
            ['plate_number' => 'H 1234 AA'],
            [
                'company_id' => 1,
                'name' => 'CAN Express 01',
                'type' => 'eksekutif',
                'total_seats' => 30,
            ]
        );

        Bus::updateOrCreate(
            ['plate_number' => 'B 5678 BB'],
            [
                'company_id' => 2,
                'name' => 'Sinar Jaya VIP 01',
                'type' => 'vip',
                'total_seats' => 25,
            ]
        );
    }
}
