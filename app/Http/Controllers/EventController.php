<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Http\Resources\EventResource;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;

class EventController extends Controller
{
    public function index()
    {
        // جلب الفعاليات مع عدد الحجوزات لحساب المقاعد المتاحة
        $events = Event::withCount('bookings')->get();
        return response()->json([
            'status' => true,
            'data'   => EventResource::collection($events)
        ]);
    }

    public function store(StoreEventRequest $request)
    {
        $event = Event::create($request->validated());
        return response()->json([
            'status' => true,
            'message' => 'Event scheduled successfully',
            'data' => new EventResource($event)
        ], 201);
    }

    public function show($id)
    {
        // تحميل كافة التفاصيل عند عرض فعالية واحدة
        $event = Event::with(['authors', 'fairEdition', 'comments'])
                    ->withCount('bookings')
                    ->findOrFail($id);
                    
        return response()->json([
            'status' => true,
            'data' => new EventResource($event)
        ]);
    }

    public function update(UpdateEventRequest $request, $id)
    {
        $event = Event::findOrFail($id);
        $event->update($request->validated());
        
        return response()->json([
            'status' => true,
            'message' => 'Event updated successfully',
            'data' => new EventResource($event)
        ]);
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        
        // فك الارتباط بالمؤلفين والحجوزات قبل الحذف
        $event->authors()->detach();
        $event->bookings()->delete(); // حذف الحجوزات المرتبطة
        
        $event->delete();

        return response()->json([
            'status' => true,
            'message' => 'Event cancelled and deleted'
        ]);
    }
}