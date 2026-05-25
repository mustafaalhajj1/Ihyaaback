<?php

namespace App\Http\Controllers;

use App\Models\Booth;
use App\Models\Hall;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MapController extends Controller
{
    /**
     * 1. جلب مخطط المعرض العام (Overview)
     * يعيد كافة القاعات والأجنحة التابعة لها لمعرفة حالتها (محجوزة أم شاغرة)
     * لتلوين الخريطة أو الصورة لدى الفرونت إند.
     */
    public function getMapOverview(): JsonResponse
    {
        // جلب القاعات مع الأجنحة ودور النشر المرتبطة بها بشكل خفيف (المعرف والاسم فقط)
        $mapData = Hall::with(['booths.publisher' => function($query) {
            $query->select('id', 'arabic_name'); 
        }])->get();

        return response()->json([
            'status' => true,
            'data'   => $mapData
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 2. البحث الذكي عن موقع دار نشر أو جناح معين داخل الخريطة
     * يتجاهل الفروقات الإملائية العربية ويعيد رقم الجناح والقاعة للفرونت إند لإضاءة الموقع على الصورة.
     */
    public function searchPublisherLocation(Request $request): JsonResponse
    {
        // التحقق من صحة المدخلات
        $request->validate([
            'search_query' => 'required|string|min:2'
        ]);

        $query = $request->input('search_query');

        // تجهيز الـ Regex لتجاهل الفروقات الإملائية للغة العربية (أ، ا، إ، آ / ة، ه / ي، ى) لضمان دقة البحث
        $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $query);
        $regexPattern = preg_replace('/[ةه]/u', '[ةه]', $regexPattern);
        $regexPattern = preg_replace('/[ىي]/u', '[ىي]', $regexPattern);

        // الاستعلام المشترك: يبحث في اسم دار النشر (arabic_name) أو برقم الجناح مباشرة
        $results = Booth::with(['hall', 'publisher'])
            ->whereHas('publisher', function ($q) use ($regexPattern) {
                $q->where('arabic_name', 'REGEXP', $regexPattern); 
            })
            ->orWhere('booth_number', 'LIKE', "%{$query}%")
            ->get();

        // إذا لم يتم العثور على أي نتائج مطابق للبحث
        if ($results->isEmpty()) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، لم يتم العثور على دار نشر أو جناح مطابق لهذا البحث.'
            ], 404, [], JSON_UNESCAPED_UNICODE);
        }

        // إرجاع البيانات بنجاح ودعم النصوص العربية الصريحة دون ترميزها كـ Unicode
        return response()->json([
            'status' => true,
            'count'  => $results->count(),
            'data'   => $results
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}