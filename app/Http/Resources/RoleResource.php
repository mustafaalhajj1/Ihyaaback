<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'name'        => $this->role_name,
            'description' => $this->description,
            
            // عرض الصلاحيات المرتبطة بهذا الدور عند الحاجة
            'permissions' => $this->whenLoaded('permissions'),
        ];
    }
}