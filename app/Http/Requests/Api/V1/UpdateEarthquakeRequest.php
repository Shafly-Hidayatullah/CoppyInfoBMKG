<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEarthquakeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'locationId' => 'sometimes|required|integer|exists:Location,locationId',
            'depth' => 'sometimes|required|integer',
            'timestampId' => 'sometimes|required|integer|exists:Timestamp,timestampId',
            'tsunami_potential' => 'sometimes|required|boolean',
            'magnitude' => 'sometimes|required|numeric',
            'affected_distance' => 'sometimes|required|numeric',
        ];
    }
}