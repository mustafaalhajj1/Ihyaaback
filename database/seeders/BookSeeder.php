<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $books = [
            [
                'title' => 'ثلاثية القاهرة (بين القصرين)',
                'description' => 'أثر أدبي خالد يسرد واقع المجتمع خلال الحرب العالمية الأولى.',
                'publication_year' => 1956,
                'language' => 'Arabic'
            ],
            [
                'title' => 'أولاد حارتنا',
                'description' => 'رواية ذات طابع رمزي وفلسفي عميق أثارت نقاشات فكرية واسعة.',
                'publication_year' => 1959,
                'language' => 'Arabic'
            ],
            [
                'title' => 'رحلتي من الشك إلى الإيمان',
                'description' => 'كتاب فكري يعرض تأملات عميقة في نشأة الكون والإيمان بالخالق.',
                'publication_year' => 1970,
                'language' => 'Arabic'
            ],
            [
                'title' => 'حوار مع صديقي الملحد',
                'description' => 'ردود عقلية وفلسفية ميسرة على الإشكالات والشبهات الفكرية الحديثة.',
                'publication_year' => 1974,
                'language' => 'Arabic'
            ],
            [
                'title' => 'العادات السبع للناس الأكثر فعالية',
                'description' => 'منهج متكامل للتطوير الشخصي والمهني قائم على المبادئ الإنسانية.',
                'publication_year' => 1989,
                'language' => 'English'
            ],
            [
                'title' => 'شروط النهضة',
                'description' => 'تحليل سوسيولوجي وثقافي دقيق لكيفية بناء السيرورة الحضارية للمجتمعات.',
                'publication_year' => 1948,
                'language' => 'Arabic'
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}