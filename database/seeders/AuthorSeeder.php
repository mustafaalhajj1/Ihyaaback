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
    // ID: 1
    \App\Models\Author::create([
        'name' => 'نجيب محفوظ',
        'nationality' => 'مصري',
        'bio' => 'روائي مصري حائز على جائزة نوبل في الأدب',
        'birth_date' => '1911-12-11',
        'death_date' => '2006-08-30',
        'image_path' => 'authors/najeeb.jpg',
        'gender' => 'male'
    ]);

    // ID: 2
    \App\Models\Author::create([
        'name' => 'ابن خلدون',
        'nationality' => 'تونسي',
        'bio' => 'مؤسس علم الاجتماع ومنظر تاريخي وقاضٍ مالكي',
        'birth_date' => '1332-05-27',
        'death_date' => '1406-03-19',
        'image_path' => 'authors/khaldun.jpg',
        'gender' => 'male'
    ]);

    // ID: 3
    \App\Models\Author::create([
        'name' => 'غابرييل غارسيا ماركيز',
        'nationality' => 'كولومبي',
        'bio' => 'روائي وصحفي حائز على جائزة نوبل، صاحب مدرسة الواقعية السحرية',
        'birth_date' => '1927-03-06',
        'death_date' => '2014-04-17',
        'image_path' => 'authors/marquez.jpg',
        'gender' => 'male'
    ]);
}
}
