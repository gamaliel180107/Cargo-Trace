<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LocationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'code'       => $this->code,
            'city'       => $this->city,
            'country'    => $this->country,
            'latitude'   => (float) $this->latitude,
            'longitude'  => (float) $this->longitude,
            'type'       => $this->type,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
