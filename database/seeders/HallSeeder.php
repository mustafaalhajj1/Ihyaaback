<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hall;

class HallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. القاعة رقم 1 (مرتبطة بالأجنحة A1, A2, A3, A4 في الـ BoothSeeder)
        Hall::create([
            'name'                 => 'القاعة الكبرى', 
            'Location_description' => 'الجناح الشرقي - الطابق الأول، بجوار بوابة الدخول الرئيسية للمعرض.'
        ]);

        // 2. القاعة رقم 2 (مرتبطة بالأجنحة B1, B2, B3 في الـ BoothSeeder لـ قاعة الشام)
        Hall::create([
            'name'                 => 'قاعة الشام والمنصات الثقافية', 
            'Location_description' => 'الجناح الغربي - الطابق الأرضي، بجانب مكتب الاستعلامات والملتقى الفكري.'
        ]);

        // 3. قاعة إضافية رقم 3 (قاعة المتنبي لتوثيق بقية أجزاء المعرض والفعاليات)
        Hall::create([
            'name'                 => 'قاعة المتنبي للآداب', 
            'Location_description' => 'الجناح الشمالي - الطابق الأول، مخصصة لدور النشر الأجنبية والترجمة.'
        ]);

        // 4. قاعة إضافية رقم 4 (مخصصة لأجنحة الأطفال والوسائل التعليمية)
        Hall::create([
            'name'                 => 'قاعة الطفولة والوسائل التعليمية', 
            'Location_description' => 'الجناح الجنوبي - الطابق الأرضي، وتضم أجنحة كتب الأطفال والوسائط التفاعلية.'
        ]);

        // 5. قاعة إضافية رقم 5 (مخصصة للندوات والتوقيع)
        Hall::create([
            'name'                 => 'صالة ابن خلدون للندوات والفعاليات', 
            'Location_description' => 'المركز الثقافي للمعرض - بجانب البوابة رقم 4 مخصصة لحفلات توقيع الكتب والندوات.'
        ]);
    }
}