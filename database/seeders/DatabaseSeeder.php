<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\ActivitySeeder;
use Database\Seeders\BuildingSeeder;
use Database\Seeders\OrganizationSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ActivitySeeder::class,
            BuildingSeeder::class,
            OrganizationSeeder::class,
        ]);
    }
}
