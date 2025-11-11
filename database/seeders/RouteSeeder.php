<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Route;

class RouteSeeder extends Seeder
{
    public function run(): void
    {
        Route::updateOrCreate(
            ['origin' => 'Semarang', 'destination' => 'Jakarta'],
            ['distance_km' => 450]
        );

        Route::updateOrCreate(
            ['origin' => 'Semarang', 'destination' => 'Surabaya'],
            ['distance_km' => 330]
        );

        Route::updateOrCreate(
            ['origin' => 'Jakarta', 'destination' => 'Bandung'],
            ['distance_km' => 150]
        );
    }
}
