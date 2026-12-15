<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::firstOrCreate(['name' => 'Komputer'], ['description' => 'Perangkat
        komputasi lab']);

        Category::firstOrCreate(['name' => 'Jaringan'], ['description' => 'Perangkat router
        dan switch']);

        Category::firstOrCreate(['name' => 'Elektronik'], ['description' => 'Perangkat
        pendukung kelistrikan']);
    }
}
