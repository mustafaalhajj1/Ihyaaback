<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// =========================================================================
// 🔥 [النظام النهائي والآمن للمشروع: التذكير بفعاليات الغد مع إمكانية الفحص الفوري]
// =========================================================================
Schedule::call(function () {
    
    // 1. تحديد تاريخ الغد بدقة (تاريخ اليوم + 1 يوم)
    $tomorrowDate = Carbon::tomorrow()->toDateString();

    // 2. جلب الفعاليات التي ستنطلق غداً حصراً (لحماية السيرفر والبيانات من التكرار)
    $tomorrowEvents = DB::table('events')
        ->where('date', $tomorrowDate)
        ->get();

    // 3. المرور على الفعاليات وإرسال الإشعارات للمشتركين بها
    foreach ($tomorrowEvents as $event) {
        
        // جلب معرفات المستخدمين الذين حجزوا في هذه الفعالية تحديداً
        $userIds = DB::table('event_bookings')
            ->where('event_id', $event->id)
            ->pluck('user_id');

        $notificationsData = [];
        $currentTime = Carbon::now();

        foreach ($userIds as $userId) {
            $notificationsData[] = [
                'user_id'    => $userId,
                'message'    => "تذكير: تنطلق غداً فعالية بعنوان ({$event->title}) في تمام الساعة {$event->time} في {$event->hall_name}. ننتظر حضورك!",
                'date'       => $currentTime,
                'status'     => 'unread',
                'created_at' => $currentTime,
                'updated_at' => $currentTime,
            ];
        }

        // إدخال الإشعارات دفعة واحدة لتسريع الأداء
        if (count($notificationsData) > 0) {
            Notification::insert($notificationsData);
        }
    }
})->everyMinute(); // تركناها تعمل كل دقيقة لتسهيل الفحص اليدوي في الترمينال بأي وقت