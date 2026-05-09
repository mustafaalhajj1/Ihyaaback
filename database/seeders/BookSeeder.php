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
    $book = \App\Models\Book::create([
        'title' => 'ثلاثية القاهرة',
        'description' => 'رواية تاريخية اجتماعية',
        'Publication_year' => '1956-01-01',
        'Language' => 'Arabic'
    ]);

    // ربط الكتاب بالمؤلف (جدول book_author)
    $book->authors()->attach(1, ['Contribution_Type' => 'Writer']);
    
    // ربط الكتاب بالتصنيف (جدول book_category)
    $book->categories()->attach(1, [
        'Is_active' => true, 
        'English_Name' => 'Novels', 
        'Arabic_Name' => 'روايات'
    ]);
}
}
