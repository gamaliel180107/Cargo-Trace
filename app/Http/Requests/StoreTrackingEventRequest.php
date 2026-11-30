<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrackingEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status'            => ['required', 'string', 'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED,CANCELLED'],
            'event_time'        => ['nullable', 'date'],
            'location_id'       => ['nullable', 'integer', 'exists:locations,id'],
            'location_name'     => ['nullable', 'string', 'max:255'],
            'latitude'          => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'         => ['nullable', 'numeric', 'between:-180,180'],
            'description'       => ['required', 'string', 'max:1000'],
            'is_exception'      => ['nullable', 'boolean'],
            'estimated_arrival' => ['nullable', 'date'],
        ];
    }
}
