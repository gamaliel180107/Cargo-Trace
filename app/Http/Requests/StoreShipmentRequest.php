<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id'             => ['nullable', 'integer', 'exists:users,id'],
            'carrier_id'              => ['required', 'integer', 'exists:carriers,id'],
            'origin_location_id'      => ['required', 'integer', 'exists:locations,id'],
            'destination_location_id' => ['required', 'integer', 'exists:locations,id', 'different:origin_location_id'],
            'cargo_type'              => ['required', 'string', 'max:255'],
            'weight_kg'               => ['required', 'numeric', 'min:0.01'],
            'volume_cbm'              => ['nullable', 'numeric', 'min:0.01'],
            'expected_departure'      => ['required', 'date'],
            'expected_arrival'        => ['required', 'date', 'after:expected_departure'],
            'estimated_arrival'       => ['nullable', 'date'],
            'items'                   => ['nullable', 'array'],
            'items.*.description'     => ['required_with:items', 'string', 'max:255'],
            'items.*.quantity'        => ['required_with:items', 'integer', 'min:1'],
            'items.*.unit'            => ['required_with:items', 'string', 'max:50'],
            'items.*.weight_kg'       => ['required_with:items', 'numeric', 'min:0'],
        ];
    }
}
