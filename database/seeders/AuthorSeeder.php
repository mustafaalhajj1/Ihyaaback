<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    \App\Models\Author::create([
        'name' => 'نجيب محفوظ',
        'nationality' => 'مصري',
        'bio' => 'روائي مصري حائز على جائزة نوبل',
        'birth_date' => '1911-12-11',
        'death_date' => '2006-08-30',
        'image_path' => 'authors/najeeb.jpg',
        'gender' => 'male'
    ]);
    \App\Models\Author::create([
        'name' => 'غسان كنفاني',
        'nationality' => 'فلسطيني',
        'bio' => 'روائي وقاص وصحفي فلسطيني',
        'birth_date' => '1936-04-09',
        'death_date' => '1972-07-08',
        'image_path' => 'authors/ghassan.jpg',
        'gender' => 'male'
    ]);
}
}
