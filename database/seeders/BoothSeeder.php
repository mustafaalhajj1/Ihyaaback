<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Booth;

class BoothSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ------------------------------------------------------------------------
        // قاعة 1: القاعة الكبرى (تفحص البحث عن الأسماء العربية المتشابهة والفروقات الإملائية)
        // ------------------------------------------------------------------------
        
        Booth::create([
            'booth_number'         => 'A1',
            'location_description' => 'الجناح A1 - بجوار المدخل الرئيسي مباشرة',
            'hall_id'              => 1,
            'fair_edition_id'      => 1,
            'publisher_id'         => 1 // دار الشروق (ابحث بـ "الشروق" أو "A1")
        ]);

        Booth::create([
            'booth_number'         => 'A2',
            'location_description' => 'الجناح A2 - في الممر الأول جهة اليمين',
            'hall_id'              => 1,
            'fair_edition_id'      => 1,
            'publisher_id'         => 2 // دار الفكر (ابحث بـ "الفكر" أو "الفكر" بالتاء/الهاء وتأكد من الـ Regex)
        ]);

        Booth::create([
            'booth_number'         => 'A3',
            'location_description' => 'الجناح A3 - بجانب المنصة الثقافية للقاعة الأولى',
            'hall_id'              => 1,
            'fair_edition_id'      => 1,
            'publisher_id'         => 3 // المؤسسة العربية للدراسات
        ]);

        // جناح شاغر (غير محجوز) في القاعة الأولى لتجربة تلوين الخريطة باللون الأخضر لدى الفرونت إند
        Booth::create([
            'booth_number'         => 'A4',
            'location_description' => 'الجناح A4 - متاح ومطل على الممر الرئيسي',
            'hall_id'              => 1,
            'fair_edition_id'      => 1,
            'publisher_id'         => null // شاغر لتجربة الـ null
        ]);


        // ------------------------------------------------------------------------
        // قاعة 2: قاعة الشام (أجنحة إضافية لتجربة التنقل بين القاعات بالـ Overview)
        // ------------------------------------------------------------------------

        Booth::create([
            'booth_number'         => 'B1',
            'location_description' => 'الجناح B1 - مدخل قاعة الشام من الجهة الشرقية',
            'hall_id'              => 2,
            'fair_edition_id'      => 1,
            'publisher_id'         => 4 // دار النهضة
        ]);

        Booth::create([
            'booth_number'         => 'B2',
            'location_description' => 'الجناح B2 - وسط قاعة الشام بجوار الأجنحة التقنية',
            'hall_id'              => 2,
            'fair_edition_id'      => 1,
            'publisher_id'         => 5 // دار المعارف
        ]);

        // جناح شاغر آخر في القاعة الثانية
        Booth::create([
            'booth_number'         => 'B3',
            'location_description' => 'الجناح B3 - نهاية الممر الخلفي لقاعة الشام',
            'hall_id'              => 2,
            'fair_edition_id'      => 1,
            'publisher_id'         => null // شاغر
        ]);
    }
}