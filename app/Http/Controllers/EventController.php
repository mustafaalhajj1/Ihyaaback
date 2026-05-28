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
     * عرض جميع الفعاليات وإتاحة البحث والفلترة للجميع (زوار ومسجلين)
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

        // 6. الترتيب من الأقرب للأبعد زمنياً وتطبيق الترقيم (Pagination)
        $events = $query->orderBy('date', 'asc')
                        ->orderBy('time', 'asc')
                        ->paginate(15);

        // 7. إرجاع النتائج مع منع تشفير النصوص العربية داخل مصفوفة الـ Pagination والبيانات
        return response()->json([
            'status' => true,
            'data'   => EventResource::collection($events)->response()->getData(true)
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /*
     * جدولة فعالية جديدة
     */
    public function store(StoreEventRequest $request)
    {
        $event = Event::create($request->validated());
        
        return response()->json([
            'status' => true,
            'message' => 'تم جدولة الفعالية بنجاح.',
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