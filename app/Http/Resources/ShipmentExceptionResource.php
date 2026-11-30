<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentExceptionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'shipment_id'    => $this->shipment_id,
            'exception_type' => $this->exception_type,
            'severity'       => $this->severity,
            'status'         => $this->status,
            'description'    => $this->description,
            'detected_at'    => $this->detected_at?->toIso8601String(),
            'resolved_at'    => $this->resolved_at?->toIso8601String(),
            'resolved_by'    => $this->resolved_by,
            'resolver'       => new UserResource($this->whenLoaded('resolver')),
            'created_at'     => $this->created_at?->toIso8601String(),
        ];
    }
}
