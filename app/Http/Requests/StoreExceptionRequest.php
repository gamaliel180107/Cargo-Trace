<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'exception_type'     => ['required', 'string', 'in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE'],
            'severity'           => ['required', 'string', 'in:LOW,MEDIUM,HIGH'],
            'description'        => ['required', 'string', 'max:1000'],
            'detected_at'        => ['nullable', 'date'],
            'delay_hours_impact' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
