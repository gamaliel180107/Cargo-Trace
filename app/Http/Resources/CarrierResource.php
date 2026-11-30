<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CarrierResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'code'          => $this->code,
            'contact_email' => $this->contact_email,
            'phone'         => $this->phone,
            'is_active'     => (bool) $this->is_active,
            'created_at'    => $this->created_at?->toIso8601String(),
        ];
    }
}
