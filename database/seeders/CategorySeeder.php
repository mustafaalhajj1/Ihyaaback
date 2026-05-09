<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Category::create(['name' => 'روايات', 'description' => 'أعمال أدبية سردية', 'icon_path' => 'icons/novels.png']);
    \App\Models\Category::create(['name' => 'تنمية بشرية', 'description' => 'كتب تطوير الذات', 'icon_path' => 'icons/self-help.png']);
}
}
