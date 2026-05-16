<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PublisherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Publisher::create([
        'arabic_name' => 'دار الشروق',
        'english_name' => 'Dar Al-Shorouk',
        'description' => 'من أعرق دور النشر العربية',
        'license_number' => 12345,
        'email' => 'info@shorouk.com'
    ]);

    // الناشر رقم 2 (الذي ستستخدمين التوكن الخاص به للاختبار)
    \App\Models\Publisher::create([
        'arabic_name' => 'دار الفكر',
        'english_name' => 'Dar Al-Fikr',
        'description' => 'دار نشر متخصصة في العلوم والآداب',
        'license_number' => 67890,
        'email' => 'info@fikr.com'
    ]);

    // الناشر رقم 3
    \App\Models\Publisher::create([
        'arabic_name' => 'المؤسسة العربية للدراسات',
        'english_name' => 'Arab Institute for Research',
        'description' => 'متخصصة في الكتب الفكرية والتاريخية',
        'license_number' => 11223,
        'email' => 'info@airp.com'
    ]);
}
}
