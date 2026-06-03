<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookCommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'comment'      => $this->content,
            'created_at'   => $this->created_at,
            'user'         => [
                'id'   => $this->user_id,
                'name' => $this->user ? $this->user->name : 'Unknown',
            ],
            'book_id'      => $this->book_id,
            'parent_id'    => $this->parent_id, // أضفنا هذا الحقل لمعرفة ما إذا كان الرد يتبع تعليقاً معيناً

            // 🔥 التعديل السحري: هنا يولد حقل الـ replies في الـ JSON
            // السطر بالأسفل يقول: "إذا قام الكنترولر بتحميل الردود (replies)، قم بتمريرها داخل هذا الحقل كمجموعة تابعة لنفس الـ Resource"
            'replies'      => BookCommentResource::collection($this->whenLoaded('replies')),
        ];
    }
}