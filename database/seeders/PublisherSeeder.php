<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Publisher;

class PublisherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // الناشر رقم 1 (مرتبط بالجناح A1)
        Publisher::create([
            'arabic_name'    => 'دار الشروق',
            'english_name'   => 'Dar Al-Shorouk',
            'description'    => 'من أعرق دور النشر العربية وتتميز بإصداراتها الأدبية والسياسية.',
            'license_number' => 'PUB-12345',
            'email'          => 'info@shorouk.com'
        ]);

        // الناشر رقم 2 (مرتبط بالجناح A2 - تفحص به الـ Regex الفكر/الفكرة)
        Publisher::create([
            'arabic_name'    => 'دار الفكر',
            'english_name'   => 'Dar Al-Fikr',
            'description'    => 'دار نشر رائدة متخصصة في العلوم، الآداب، والدراسات الإسلامية المعاصرة.',
            'license_number' => 'PUB-67890',
            'email'          => 'info@fikr.com'
        ]);

        // الناشر رقم 3 (مرتبط بالجناح A3)
        Publisher::create([
            'arabic_name'    => 'المؤسسة العربية للدراسات',
            'english_name'   => 'Arab Institute for Research',
            'description'    => 'متخصصة في نشر الكتب الفكرية، التاريخية، والروايات العربية المتميزة.',
            'license_number' => 'PUB-11223',
            'email'          => 'info@airp.com'
        ]);

        // 🔥 الناشر رقم 4 (مرتبط بالجناح B1 في قاعة الشام)
        Publisher::create([
            'arabic_name'    => 'دار النهضة العربية',
            'english_name'   => 'Dar Al-Nahda',
            'description'    => 'متخصصة في الكتب الجامعية، الأبحاث القانونية، والمراجع العلمية.',
            'license_number' => 'PUB-44556',
            'email'          => 'info@nahda.com'
        ]);

        // 🔥 الناشر رقم 5 (مرتبط بالجناح B2 في قاعة الشام)
        Publisher::create([
            'arabic_name'    => 'دار المعارف',
            'english_name'   => 'Dar Al-Maaref',
            'description'    => 'من أقدم المؤسسات الثقافية والنشر في العالم العربي، وتشتهر بسلاسلها التعليمية والقصصية للأطفال.',
            'license_number' => 'PUB-77889',
            'email'          => 'info@maaref.com'
        ]);
    }
}