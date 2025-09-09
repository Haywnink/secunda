<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Building;
use App\Models\Organization;
use App\Models\Phone;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $building1 = Building::first();
        $building2 = Building::skip(1)->first();
        $building3 = Building::skip(2)->first();

        $food = Activity::where('name', 'Еда')->first();
        $meat = Activity::where('name', 'Мясная продукция')->first();
        $milk = Activity::where('name', 'Молочная продукция')->first();
        $auto = Activity::where('name', 'Автомобили')->first();
        $cars = Activity::where('name', 'Легковые')->first();
        $trucks = Activity::where('name', 'Грузовые')->first();

        $orga = Organization::create(['name' => 'ООО "Рога и Копыта"', 'building_id' => $building2->id]);
        $orga->activities()->sync([$meat->id, $milk->id]);
        Phone::create(['organization_id' => $orga->id, 'phone' => '2-222-222']);
        Phone::create(['organization_id' => $orga->id, 'phone' => '3-333-333']);

        $orgb = Organization::create(['name' => 'ИП Молочные Реки', 'building_id' => $building1->id]);
        $orgb->activities()->sync([$milk->id, $food->id]);
        Phone::create(['organization_id' => $orgb->id, 'phone' => '8-923-666-13-13']);

        $orgc = Organization::create(['name' => 'ПАО АвтоСвіт', 'building_id' => $building3->id]);
        $orgc->activities()->sync([$auto->id, $cars->id]);
        Phone::create(['organization_id' => $orgc->id, 'phone' => '+7-999-000-00-01']);

        $orgd = Organization::create(['name' => 'ООО ГрузАвто', 'building_id' => $building3->id]);
        $orgd->activities()->sync([$auto->id, $trucks->id]);
        Phone::create(['organization_id' => $orgd->id, 'phone' => '+7-999-000-00-02']);
    }
}





