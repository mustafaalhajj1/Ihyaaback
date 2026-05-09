<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
  {
    \App\Models\Hall::create(['name' => 'القاعة الكبرى', 'Location_description' => 'الجناح الشرقي - الطابق الأول']);
    \App\Models\Hall::create(['name' => 'قاعة المتنبي', 'Location_description' => 'الجناح الغربي - بجانب المدخل الرئيسي']);
  }
}
