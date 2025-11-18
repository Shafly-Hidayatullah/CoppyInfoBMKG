<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreAirQualityRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'air_qualityId' => 'required|integer|unique:Air_Quality,air_qualityId',
            'locationId' => 'required|integer|exists:Location,locationId',
            'timestampId' => 'required|integer|exists:Timestamp,timestampId',
            'pm25_value' => 'required|numeric',
        ];
    }
}