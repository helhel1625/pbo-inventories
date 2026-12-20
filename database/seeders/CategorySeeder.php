<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::firstOrCreate(['name' => 'Komputer'],   ['description' => 'Perangkat komputasi laboratorium']);
        Category::firstOrCreate(['name' => 'Jaringan'],   ['description' => 'Perangkat komunikasi dan jaringan']);
        Category::firstOrCreate(['name' => 'Elektronik'], ['description' => 'Perangkat pendukung dan alat ukur']);
    }
}
