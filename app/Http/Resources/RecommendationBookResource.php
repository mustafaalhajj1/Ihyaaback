<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecommendationBookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title'            => $this->title,            // اسم الكتاب
            'publication_year' => $this->publication_year, // سنة النشر
            
            // جلب اسم أول مؤلف (أو دمج الأسماء إذا كان هناك أكثر من مؤلف)
            'author'           => $this->authors->first()?->name ?? 'غير محدد',
            
            // جلب اسم أول تصنيف ينتمي له الكتاب
            'category'         => $this->categories->first()?->name ?? 'غير محدد',
            
            // جلب اسم دار النشر (تأكدي من اسم العلاقة في الموديل لديكِ، سواء كانت publisher أو publishers)
            'publisher' => $this->publishers->first()?->arabic_name ?? 'غير محدد',
        ];
    }
}