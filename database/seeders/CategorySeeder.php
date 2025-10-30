<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Traktor Besar (20 ton)']);
        Category::create(['name' => 'Traktor Sedang (10-20 ton)']);
        Category::create(['name' => 'Traktor Kecil (<10 ton)']);
    }
}
