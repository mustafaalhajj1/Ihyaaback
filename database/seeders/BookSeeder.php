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
                'language' => 'Arabic',
                'cover_image' => 'https://covers.openlibrary.org/b/id/8231917-L.jpg'
            ],
            [
                'title' => 'أولاد حارتنا',
                'description' => 'رواية ذات طابع رمزي وفلسفي عميق أثارت نقاشات فكرية واسعة.',
                'publication_year' => 1959,
                'language' => 'Arabic',
                'cover_image' => 'https://covers.openlibrary.org/b/id/8225014-L.jpg'
            ],
            [
                'title' => 'رحلتي من الشك إلى الإيمان',
                'description' => 'كتاب فكري يعرض تأملات عميقة في نشأة الكون والإيمان بالخالق.',
                'publication_year' => 1970,
                'language' => 'Arabic',
                'cover_image' => 'https://covers.openlibrary.org/b/id/12345678-L.jpg'
            ],
            [
                'title' => 'حوار مع صديقي الملحد',
                'description' => 'ردود عقلية وفلسفية ميسرة على الإشكالات والشبهات الفكرية الحديثة.',
                'publication_year' => 1974,
                'language' => 'Arabic',
                'cover_image' => 'https://covers.openlibrary.org/b/id/87654321-L.jpg'
            ],
            [
                'title' => 'العادات السبع للناس الأكثر فعالية',
                'description' => 'منهج متكامل للتطوير الشخصي والمهني قائم على المبادئ الإنسانية.',
                'publication_year' => 1989,
                'language' => 'English',
                'cover_image' => 'https://covers.openlibrary.org/b/id/8091016-L.jpg'
            ],
            [
                'title' => 'شروط النهضة',
                'description' => 'تحليل سوسيولوجي وثقافي دقيق لكيفية بناء السيرورة الحضارية للمجتمعات.',
                'publication_year' => 1948,
                'language' => 'Arabic',
                'cover_image' => 'https://covers.openlibrary.org/b/id/11223344-L.jpg'
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}