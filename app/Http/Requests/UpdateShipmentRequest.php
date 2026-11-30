<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'carrier_id'              => ['sometimes', 'integer', 'exists:carriers,id'],
            'cargo_type'              => ['sometimes', 'string', 'max:255'],
            'weight_kg'               => ['sometimes', 'numeric', 'min:0.01'],
            'volume_cbm'              => ['nullable', 'numeric', 'min:0.01'],
            'expected_departure'      => ['sometimes', 'date'],
            'expected_arrival'        => ['sometimes', 'date'],
            'estimated_arrival'       => ['nullable', 'date'],
            'current_status'          => ['sometimes', 'string', 'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED,CANCELLED'],
            'delay_reason'            => ['nullable', 'string', 'max:500'],
        ];
    }
}
