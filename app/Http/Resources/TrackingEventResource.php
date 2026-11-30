<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TrackingEventResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'            => $this->id,
            'shipment_id'   => $this->shipment_id,
            'status'        => $this->status,
            'event_time'    => $this->event_time?->toIso8601String(),
            'location_id'   => $this->location_id,
            'location_name' => $this->location_name,
            'latitude'      => $this->latitude !== null ? (float) $this->latitude : null,
            'longitude'     => $this->longitude !== null ? (float) $this->longitude : null,
            'description'   => $this->description,
            'is_exception'  => (bool) $this->is_exception,
            'created_by'    => $this->created_by,
            'creator'       => new UserResource($this->whenLoaded('creator')),
            'location'      => new LocationResource($this->whenLoaded('location')),
            'created_at'    => $this->created_at?->toIso8601String(),
        ];
    }
}
