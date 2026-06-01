<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Http\Resources\EventResource;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /*
     * عرض جميع الفعاليات وإتاحة البحث والفلترة والترتيب التفاعلي للجميع (زوار ومسجلين)
     */
    public function index(Request $request)
    {
        // 1. بناء الاستعلام الأساسي وتحميل العلاقات مسبقاً (Eager Loading) لمنع مشكلة N+1
        // 🔥 تم تحميل علاقة الـ bookings لحساب المقاعد المتبقية ديناميكياً
        $query = Event::with(['hall', 'booth', 'fairEdition', 'authors', 'bookings'])
                    ->withCount('bookings');

        // 2. البحث النصي بالعنوان مع ميزة تسوية الحروف العربية (REGEXP)
        $query->when($request->title, function ($q, $title) {
            $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $title);
            $regexPattern = preg_replace('/[ةه]/u', '[ةه]', $regexPattern);
            $regexPattern = preg_replace('/[ىي]/u', '[ىي]', $regexPattern);

            $q->where('title', 'REGEXP', $regexPattern);
        });

        // 3. الفلترة حسب القاعة (Hall ID)
        $query->when($request->hall_id, function ($q, $hallId) {
            $q->where('hall_id', $hallId);
        });

        // 4. الفلترة حسب تاريخ الفعالية (Date)
        $query->when($request->date, function ($q, $date) {
            $q->whereDate('date', $date);
        });

        // 5. الفلترة الذكية حسب نوع الفعالية الـ Enum مع تسوية الحروف
        $query->when($request->type, function ($q, $type) {
            $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $type);
            $regexPattern = preg_replace('/[ةه]/u', '[ةه]', $regexPattern);
            $regexPattern = preg_replace('/[ىي]/u', '[ىي]', $regexPattern);

            $q->where('type', 'REGEXP', $regexPattern);
        });

        // ======= [ 🔥 التعديل الجديد والمطور: نظام التصنيف والترتيب التفاعلي للفعاليات 🔥 ] =======
        // يلبي متطلبات البند (15 - فقرة 2) من وثيقة التحليل بالملّي بناءً على متغير sort_by
        if ($request->sort_by === 'most_booked') {
            // أ. الترتيب حسب الأكثر حجزاً وإقبالاً (يعرض الفعاليات ذات النشاط الأعلى في المعرض أولاً)
            $query->orderByDesc('bookings_count');
        } else {
            // ب. الترتيب الافتراضي: الزمني الطبيعي (من الفعالية الأقرب للموعد إلى الأبعد زمنياً)
            $query->orderBy('date', 'asc')
                  ->orderBy('time', 'asc');
        }
        // ======================================================================================

        // 7. تطبيق الترقيم (Pagination) لـ 15 فعالية بالصفحة
        $events = $query->paginate(15);

        // 8. إرجاع النتائج مع منع تشفير النصوص العربية داخل مصفوفة الـ Pagination والبيانات
        return response()->json([
            'status' => true,
            'data'   => EventResource::collection($events)->response()->getData(true)
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /*
     * جدولة فعالية جديدة وإرسال إشعار فوري لجميع المستخدمين العاديين
     */
    public function store(StoreEventRequest $request)
    {
        // 1. إنشاء الفعالية الجديدة في قاعدة البيانات
        $event = Event::create($request->validated());
        
        // 2. جلب جميع معرفات المستخدمين (باستثناء الأدمن منشئ الفعالية)
        $userIds = \Illuminate\Support\Facades\DB::table('users')
            ->where('id', '!=', auth()->id()) 
            ->pluck('id');

        $notificationsData = [];
        $currentTime = \Carbon\Carbon::now();

        // 3. بناء مصفوفة الإشعارات الجماعية لجميع المستخدمين
        foreach ($userIds as $userId) {
            $notificationsData[] = [
                'user_id'    => $userId,
                'message'    => "تم إضافة فعالية جديدة في المعرض بعنوان ({$event->title})، ستُقام بتاريخ {$event->date}. سارع بحجز مقعدك الآن!",
                'date'       => $currentTime,
                'status'     => 'unread',
                'created_at' => $currentTime,
                'updated_at' => $currentTime,
            ];
        }// 4. إدخال الإشعارات دفعة واحدة في قاعدة البيانات (Bulk Insert) لتجنب بطء السيرفر
        if (count($notificationsData) > 0) {
            \App\Models\Notification::insert($notificationsData);
        }
        
        // 5. إرجاع الرد الناجح لـ Postman
        return response()->json([
            'status' => true,
            'message' => 'تم جدولة الفعالية بنجاح وإرسال الإشعارات للمستخدمين.',
            'data' => new EventResource($event)
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

    /*
     * عرض تفاصيل فعالية واحدة
     */
    public function show($id)
    {
        // 🔥 تم إضافة 'bookings' هنا لتتوافق مع تقرير المقاعد في الـ Resource
        $event = Event::with(['authors', 'fairEdition', 'comments', 'hall', 'booth', 'bookings'])
                      ->withCount('bookings')
                      ->findOrFail($id);
                    
        return response()->json([
            'status' => true,
            'data' => new EventResource($event)
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /*
     * تحديث بيانات الفعالية
     */
    public function update(UpdateEventRequest $request, $id)
    {
        $event = Event::findOrFail($id);
        $event->update($request->validated());
        
        return response()->json([
            'status' => true,
            'message' => 'تم تحديث بيانات الفعالية بنجاح.',
            'data' => new EventResource($event)
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * إلغاء الفعالية وحذفها
     */
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        
        // فك الارتباط بالمؤلفين والحجوزات قبل الحذف لضمان سلامة قيد البيانات (Integrity)
        $event->authors()->detach();
        $event->bookings()->delete(); 
        
        $event->delete();
        return response()->json([
            'status' => true,
            'message' => 'تم إلغاء الفعالية وحذفها من النظام الشامل.'
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}