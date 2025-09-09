<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        Building::create([
            'address' => 'г. Москва, ул. Ленина 1, офис 3',
            'latitude' => 55.7558,
            'longitude' => 37.6176,
        ]);
        Building::create([
            'address' => 'г. Москва, ул. Блюхера 32/1',
            'latitude' => 55.7512,
            'longitude' => 37.6184,
        ]);
        Building::create([
            'address' => 'г. Санкт-Петербург, Невский проспект 10',
            'latitude' => 59.9343,
            'longitude' => 30.3351,
        ]);
    }
}





