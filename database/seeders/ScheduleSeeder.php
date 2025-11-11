<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use Carbon\Carbon;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        Schedule::create([
            'bus_id' => 1,
            'route_id' => 1,
            'departure_time' => Carbon::now()->addDay(),
            'arrival_time' => Carbon::now()->addDay()->addHours(8),
            'price' => 250000.00,
        ]);

        Schedule::create([
            'bus_id' => 2,
            'route_id' => 2,
            'departure_time' => Carbon::now()->addDays(2),
            'arrival_time' => Carbon::now()->addDays(2)->addHours(6),
            'price' => 200000.00,
        ]);
    }
}
