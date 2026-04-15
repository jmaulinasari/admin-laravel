<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Service::create(['name' => 'Cuci + Gosok', 'price_per_kg' => 5000]);
        \App\Models\Service::create(['name' => 'Cuci saja', 'price_per_kg' => 4500]);
        \App\Models\Service::create(['name' => 'Gosok saja', 'price_per_kg' => 5000]);
        \App\Models\Service::create(['name' => 'Laundry besar', 'price_per_kg' => 7000]);
    }
}
