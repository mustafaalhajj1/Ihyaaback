<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'name' => 'نجيب محفوظ',
                'nationality' => 'مصري',
                'bio' => 'روائي وأديب مصري، يعد أول أديب عربي يحوز جائزة نوبل في الآداب عام 1988.',
                'birth_date' => '1911-12-11',
                'death_date' => '2006-08-30',
                'image_path' => 'authors/mahfouz.png',
                'gender' => 'male'
            ],
            [
                'name' => 'د. مصطفى محمود',
                'nationality' => 'مصري',
                'bio' => 'مفكر وطبيب وكاتب مصري، ألف العديد من الكتب الفكرية والفلسفية وصاحب برنامج العلم والإيمان.',
                'birth_date' => '1921-12-27',
                'death_date' => '2009-10-31',
                'image_path' => 'authors/mostafa.png',
                'gender' => 'male'
            ],
            [
                'name' => 'ستيفن كوفي',
                'nationality' => 'أمريكي',
                'bio' => 'كاتب ومؤلف ومحاضر مشهور، نالت كتبه شهرة واسعة في التنمية البشرية والإدارة الشخصية.',
                'birth_date' => '1932-10-24',
                'death_date' => '2012-07-16',
                'image_path' => 'authors/covey.png',
                'gender' => 'male'
            ],
            [
                'name' => 'مالك بن نبي',
                'nationality' => 'جزائري',
                'bio' => 'مفكر وعالم اجتماع جزائري، يعتبر من أبرز المفكرين الذين اهتموا ببحث مشكلات الحضارة والنهضة.',
                'birth_date' => '1905-01-01',
                'death_date' => '1973-10-31',
                'image_path' => 'authors/malek.png',
                'gender' => 'male'
            ]
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }
    }
}