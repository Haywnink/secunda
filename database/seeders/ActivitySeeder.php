<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $food = Activity::create(['name' => 'Еда', 'depth' => 1]);
        $meat = Activity::create(['name' => 'Мясная продукция', 'parent_id' => $food->id, 'depth' => 2]);
        $milk = Activity::create(['name' => 'Молочная продукция', 'parent_id' => $food->id, 'depth' => 2]);

        $auto = Activity::create(['name' => 'Автомобили', 'depth' => 1]);
        $trucks = Activity::create(['name' => 'Грузовые', 'parent_id' => $auto->id, 'depth' => 2]);
        $cars = Activity::create(['name' => 'Легковые', 'parent_id' => $auto->id, 'depth' => 2]);
        $parts = Activity::create(['name' => 'Запчасти', 'parent_id' => $auto->id, 'depth' => 2]);
        Activity::create(['name' => 'Аксессуары', 'parent_id' => $parts->id, 'depth' => 3]);
    }
}


