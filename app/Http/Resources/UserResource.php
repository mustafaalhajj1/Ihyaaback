<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'email'        => $this->email,
            'contact_info' => $this->contact_info,
            'role_info'    => new RoleResource($this->whenLoaded('role')),

            // ✅ publisher_id — يطلبه الفرونت في AuthContext و BooksContext
            // يُعيد أول publisher مرتبط بالمستخدم (للناشرين)
            'publisher_id' => $this->publisher_id ?? $this->publishers()->first()?->id ?? null,

            'created_at'   => $this->created_at,
        ];
    }
}