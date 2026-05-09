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
}
}
