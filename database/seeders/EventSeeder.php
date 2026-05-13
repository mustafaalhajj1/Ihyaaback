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
            [
                'title' => 'افتتاح معرض دمشق الدولي للكتاب',
                'description' => 'حفل افتتاح الدورة الجديدة للمعرض بحضور شخصيات ثقافية بارزة.',
                'date' => '2026-08-01',
                'time' => '10:00:00',
                'hall_name' => 'القاعة الرئيسية',
                'num_of_seats' => 500,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => $boothId,
            ],
            [
                'title' => 'ندوة حول أدب الطفل',
                'description' => 'مناقشة أهمية القصص التفاعلية في تنمية ذكاء الطفل العربي.',
                'date' => '2026-08-02',
                'time' => '17:30:00',
                'hall_name' => 'قاعة المؤتمرات B',
                'num_of_seats' => 150,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => null, // اختياري كما في الـ migration
            ],
            [
                'title' => 'أمسية شعرية - شعراء من الشام',
                'description' => 'قراءات شعرية مميزة لمجموعة من الشعراء السوريين المعاصرين.',
                'date' => '2026-08-03',
                'time' => '19:00:00',
                'hall_name' => 'المسرح المكشوف',
                'num_of_seats' => 300,
                'user_id' => $adminId,
                'fair_edition_id' => $fairId,
                'hall_id' => $hallId,
                'booth_id' => $boothId,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}