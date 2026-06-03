<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventCommentResource extends JsonResource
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
            'comment_body' => $this->content,
            'posted_at'    => $this->created_at,
            'user'         => [
                'id'   => $this->user_id,
                'name' => $this->user ? $this->user->name : 'Unknown',
            ],
            'event'        => [
                'id'    => $this->event_id,
                'title' => $this->event ? $this->event->title : 'Event Deleted',
            ],
            'parent_id'    => $this->parent_id, // أضفنا هذا الحقل لتتبع الشجرة برمجياً بالفرونت إند

            // 🔥 التعديل السحري: هنا يولد حقل الـ replies تكرارياً لتعليقات الفعاليات
            // إذا قام الكنترولر بشحن الردود (with('replies.user'))، سيتم عرضها متداخلة هنا فوراً
            'replies'      => EventCommentResource::collection($this->whenLoaded('replies')),
        ];
    }
}