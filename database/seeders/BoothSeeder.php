<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoothSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Booth::create([
        'location_description' => 'الجناح A1 - بجوار المدخل',
        'hall_id' => 1,          // القاعة الكبرى
        'fair_edition_id' => 1,  // دورة 2026
        'publisher_id' => 1      // دار الشروق
    ]);
}
}
