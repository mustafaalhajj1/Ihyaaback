<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // الكتاب الأول: ثلاثية القاهرة
        $book1 = \App\Models\Book::create([
            'title' => 'ثلاثية القاهرة',
            'description' => 'رواية تاريخية اجتماعية تدور أحداثها في القاهرة في النصف الأول من القرن العشرين',
            'publication_year' => '1956',
            'language' => 'Arabic'
        ]);

        $book1->authors()->attach(1, ['Contribution_Type' => 'Writer']);
        $book1->categories()->attach(1, [
            'is_active' => true, 
            'english_name' => 'Novels', 
            'arabic_name' => 'روايات'
        ]);
        $book1->publishers()->attach(1);

        // الكتاب الثاني: مقدمة ابن خلدون
        $book2 = \App\Models\Book::create([
            'title' => 'مقدمة ابن خلدون',
            'description' => 'كتاب يتناول علم الاجتماع والتاريخ والسياسة والعمران البشري',
            'publication_year' => '1377',
            'language' => 'Arabic'
        ]);

        $book2->authors()->attach(2, ['Contribution_Type' => 'Writer']); // افترضنا وجود مؤلف برقم 2
        $book2->categories()->attach(2, [
            'is_active' => true, 
            'english_name' => 'History', 
            'arabic_name' => 'تاريخ'
        ]);
        $book2->publishers()->attach(2);

        // الكتاب الثالث: مائة عام من العزلة
        $book3 = \App\Models\Book::create([
            'title' => 'مائة عام من العزلة',
            'description' => 'رواية تجسد الواقعية السحرية وتحكي قصة عائلة بوينديا',
            'publication_year' => '1967',
            'language' => 'Spanish'
        ]);

        $book3->authors()->attach(3, ['Contribution_Type' => 'Writer']); // افترضنا وجود مؤلف برقم 3
        $book3->categories()->attach(3, [
            'is_active' => true, 
            'english_name' => 'Novels', 
            'arabic_name' => 'روايات'
        ]);
        $book3->publishers()->attach(3);
    }
}