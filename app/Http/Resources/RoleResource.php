<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            // ✅ إرسال الاثنين: name (يستخدمه AuthContext) و role_name (يستخدمه Login.jsx)
            'name'        => $this->role_name,
            'role_name'   => $this->role_name,
            'description' => $this->description,
            'permissions' => $this->whenLoaded('permissions'),
        ];
    }
}