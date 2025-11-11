<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BusCompany;

class BusCompanySeeder extends Seeder
{
    public function run(): void
    {
        BusCompany::updateOrCreate(
            ['name' => 'PO CAN Travel'],
            [
                'logo' => null,
                'description' => 'Perusahaan bus dengan layanan cepat dan nyaman.',
            ]
        );

        BusCompany::updateOrCreate(
            ['name' => 'PO Sinar Jaya'],
            [
                'logo' => null,
                'description' => 'Layanan bus antar kota yang terpercaya.',
            ]
        );
    }
}
