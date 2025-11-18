<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAirQualityRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'locationId' => 'sometimes|required|integer|exists:Location,locationId',
            'timestampId' => 'sometimes|required|integer|exists:Timestamp,timestampId',
            'pm25_value' => 'sometimes|required|numeric',
        ];
    }
}