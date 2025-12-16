<?php

namespace Database\Seeders;

use App\Models\Barber;
use Illuminate\Database\Seeder;

class BarberSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Ronnel Billete',
            'Joshua Rago',
            'Reuel Laceda',
            'Deonix Tabios',
        ];

        foreach ($names as $name) {
            Barber::firstOrCreate(['name' => $name]);
        }
    }
}
