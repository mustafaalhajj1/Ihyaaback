<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;
use App\Models\FairEdition;
use App\Models\Hall;
use App\Models\Booth;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    public function run()
    {
        // تعطيل قيود المفاتيح الأجنبية لتنظيف الجدول
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Event::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // جلب أول معرفات متاحة من الجداول المرتبطة لضمان عدم حدوث خطأ
        $adminId = User::whereHas('role', function($q){ $q->where('role_name', 'admin'); })->first()->id ?? 1;
        $fairId = FairEdition::first()->id ?? 1;
        $hallId = Hall::first()->id ?? 1;
        $boothId = Booth::first()->id ?? null;

        $events = [
            // 1. شعرية
            [
                'title' => 'أمسية شعرية - شعراء من الشام',
                'description' => 'قراءات شعرية مميزة لمجموعة من الشعراء السوريين المعاصرين.',
                'date' => '2026-08-01',
                'time' => '19:00:00',
                'hall_name' => 'المسرح المكشوف',
                'num_of_seats' => 300,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => $boothId,
                'type' => 'شعرية',
            ],
            // 2. مسرح أطفال
            [
                'title' => 'ندوة مسرح الطفل التفاعلي',
                'description' => 'مناقشة أهمية القصص التفاعلية والعروض الحية في تنمية ذكاء الطفل العربي.',
                'date' => '2026-08-02',
                'time' => '19:00:00',
                'hall_name' => 'قاعة المؤتمرات B',
                'num_of_seats' => 150,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => null,
                'type' => 'مسرح أطفال',
            ],
            // 3. توقيع كتب
            [
                'title' => 'حفل توقيع رواية "أجراس دمشق"',
                'description' => 'جلسة مفتوحة مع الكاتب لتوقيع الإصدار الجديد ومناقشة فصول الرواية مع القراء.',
                'date' => '2026-08-03',
                'time' => '16:00:00',
                'hall_name' => 'جناح التوقيع الرئيسي',
                'num_of_seats' => 100,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => $boothId,
                'type' => 'توقيع كتب',
            ],
            // 4. تاريخية
            [
                'title' => 'ندوة: دمشق في المخطوطات القديمة',
                'description' => 'قراءة تاريخية موسعة في الوثائق والمخطوطات النادرة التي تؤرخ لمدينة دمشق عبر العصور.',
                'date' => '2026-08-04',
                'time' => '14:00:00',
                'hall_name' => 'قاعة المأمون',
                'num_of_seats' => 200,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => null,
                'type' => 'تاريخية',
            ],
            // 5. سياسية
            [
                'title' => 'حوارية: العلاقات الدولية والشرق الأوسط المعاصر',
                'description' => 'قراءة تحليلية في الأبعاد السياسية والاقتصادية المؤثرة على خريطة الثقافة العربية.',
                'date' => '2026-08-05',
                'time' => '18:00:00',
                'hall_name' => 'القاعة المستديرة',
                'num_of_seats' => 250,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => null,
                'type' => 'سياسية',
            ],
            // 6. متنوعة
            [
                'title' => 'ملتقى صناع المحتوى الثقافي الرقمي',
                'description' => 'جلسة حوارية تجمع صناع المحتوى على الإنترنت لمناقشة أساليب تقريب الكتاب للجيل الجديد.',
                'date' => '2026-08-06',
                'time' => '15:00:00',
                'hall_name' => 'قاعة التكنولوجيا والابتكار',
                'num_of_seats' => 180,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => $boothId,
                'type' => 'متنوعة',
            ],

            // =========================================================================
            // ⚠️ فعاليات متعارضة (بنفس التاريخ والوقت تماماً) لاختبار لوحة تحكم الأدمن ونظام منع التعارض للزائر
            // =========================================================================
            
            // الفعالية المتعارضة الأولى (سياسية في القاعة الشامية)
            [
                'title' => 'محاضرة: الجغرافيا السياسية للمنطقة العربية',
                'description' => 'تحليل سياسي دقيق للأحداث الراهنة وأثرها على مستقبل التبادل الثقافي.',
                'date' => '2026-08-10', // نفس تاريخ الفعالية بالأسفل
                'time' => '12:00:00', // نفس وقت الفعالية بالأسفل
                'hall_name' => 'القاعة الشامية',
                'num_of_seats' => 150,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => null,
                'type' => 'سياسية',
            ],
            // الفعالية المتعارضة الثانية (متنوعة في قاعة رضا سعيد - تتعارض تماماً مع المحاضرة السياسية أعلاه)
            [
                'title' => 'ورشة عمل: أساسيات الترجمة الفورية للمؤتمرات',
                'description' => 'تدريب عملي تفاعلي للمترجمين الشباب على تقنيات الترجمة الفورية المعتمدة في المعارض الدولية.',
                'date' => '2026-08-10', // نفس تاريخ الفعالية بالأعلى
                'time' => '12:00:00', // نفس وقت الفعالية بالأعلى
                'hall_name' => 'قاعة رضا سعيد',
                'num_of_seats' => 80,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => $boothId,
                'type' => 'متنوعة',
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}