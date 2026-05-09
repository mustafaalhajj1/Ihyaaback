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
            'role_info'    => new RoleResource($this->whenLoaded('role')), // تأكد من وجود RoleResource
            'created_at'   => $this->created_at,
        ];
    }
}