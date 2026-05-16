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
    // ID: 1
    \App\Models\Category::create([
        'name' => 'روايات', 
        'description' => 'أعمال أدبية سردية طويلة', 
        'icon_path' => 'icons/novels.png'
    ]);
    
    // ID: 2
    \App\Models\Category::create([
        'name' => 'تاريخ', 
        'description' => 'كتب توثق الأحداث والوقائع التاريخية', 
        'icon_path' => 'icons/history.png'
    ]);

    // ID: 3
    \App\Models\Category::create([
        'name' => 'تنمية بشرية', 
        'description' => 'كتب تطوير الذات والمهارات', 
        'icon_path' => 'icons/self-help.png'
    ]);
}
}
