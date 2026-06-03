<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        // الصور موجودة في public/images/ داخل Laravel
        // تُعاد كـ: http://localhost:8000/images/book1.jpg
        // Author IDs:    1=نجيب محفوظ, 2=د.مصطفى محمود, 3=ستيفن كوفي, 4=مالك بن نبي
        // Category IDs:  1=روايات وأدب, 2=فكر وعلم نفس, 3=تاريخ وحضارة
        // Publisher IDs: 1=دار الشروق, 2=دار الفكر, 3=المؤسسة العربية, 4=دار النهضة, 5=دار المعارف

        $books = [
            [
                'data' => [
                    'title'            => 'ثلاثية القاهرة (بين القصرين)',
                    'description'      => 'أثر أدبي خالد يسرد واقع المجتمع المصري خلال الحرب العالمية الأولى عبر ثلاثة أجزاء تتتبع عائلة السيد أحمد عبد الجواد.',
                    'publication_year' => 1956,
                    'language'         => 'Arabic',
                    'cover_image'      => 'images/book1.jpg',
                ],
                'authors'    => [1],
                'categories' => [1],
                'publishers' => [1],
            ],
            [
                'data' => [
                    'title'            => 'أولاد حارتنا',
                    'description'      => 'رواية ذات طابع رمزي وفلسفي عميق تسرد تاريخ حارة تمثل البشرية، أثارت نقاشات فكرية واسعة منذ نشرها.',
                    'publication_year' => 1959,
                    'language'         => 'Arabic',
                    'cover_image'      => 'images/book2.jpg',
                ],
                'authors'    => [1],
                'categories' => [1],
                'publishers' => [1],
            ],
            [
                'data' => [
                    'title'            => 'رحلتي من الشك إلى الإيمان',
                    'description'      => 'كتاب فكري يعرض تأملات عميقة في نشأة الكون والإيمان بالخالق، يروي فيه المؤلف تجربته الشخصية من الإلحاد إلى الإيمان.',
                    'publication_year' => 1970,
                    'language'         => 'Arabic',
                    'cover_image'      => 'images/book3.jpg',
                ],
                'authors'    => [2],
                'categories' => [2],
                'publishers' => [2],
            ],
            [
                'data' => [
                    'title'            => 'حوار مع صديقي الملحد',
                    'description'      => 'ردود عقلية وفلسفية ميسرة على الإشكالات والشبهات الفكرية الحديثة، يتناول فيها المؤلف أسئلة الوجود والغاية.',
                    'publication_year' => 1974,
                    'language'         => 'Arabic',
                    'cover_image'      => 'images/book4.jpg',
                ],
                'authors'    => [2],
                'categories' => [2],
                'publishers' => [2],
            ],
            [
                'data' => [
                    'title'            => 'العادات السبع للناس الأكثر فعالية',
                    'description'      => 'منهج متكامل للتطوير الشخصي والمهني قائم على المبادئ الإنسانية الخالدة، يُعدّ من أكثر كتب التنمية البشرية مبيعاً في التاريخ.',
                    'publication_year' => 1989,
                    'language'         => 'English',
                    'cover_image'      => 'images/book5.jpg',
                ],
                'authors'    => [3],
                'categories' => [2],
                'publishers' => [3],
            ],
            [
                'data' => [
                    'title'            => 'شروط النهضة',
                    'description'      => 'تحليل سوسيولوجي وثقافي دقيق لكيفية بناء السيرورة الحضارية للمجتمعات، يطرح فيه المفكر رؤيته لأسباب تخلف العالم الإسلامي.',
                    'publication_year' => 1948,
                    'language'         => 'Arabic',
                    'cover_image'      => 'images/book6.jpg',
                ],
                'authors'    => [4],
                'categories' => [3],
                'publishers' => [3],
            ],
            [
                'data' => [
                    'title'            => 'مشكلة الأفكار في العالم الإسلامي',
                    'description'      => 'يتناول مالك بن نبي في هذا الكتاب أزمة الفكر في العالم الإسلامي ويقترح مسارات للنهوض الحضاري.',
                    'publication_year' => 1970,
                    'language'         => 'Arabic',
                    'cover_image'      => 'images/book7.jpg',
                ],
                'authors'    => [4],
                'categories' => [3, 2],
                'publishers' => [4],
            ],
            [
                'data' => [
                    'title'            => 'اللص والكلاب',
                    'description'      => 'رواية وجودية لنجيب محفوظ تتناول قضايا الانتقام والخيانة والعدالة من خلال قصة سعيد مهران بعد خروجه من السجن.',
                    'publication_year' => 1961,
                    'language'         => 'Arabic',
                    'cover_image'      => 'images/book8.jpg',
                ],
                'authors'    => [1],
                'categories' => [1],
                'publishers' => [5],
            ],
        ];

        foreach ($books as $entry) {
            $book = Book::create($entry['data']);
            $book->authors()->attach($entry['authors']);
            $book->categories()->attach($entry['categories']);
            $book->publishers()->attach($entry['publishers']);
        }
    }
}