<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreEarthquakeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'earthquakeId' => 'required|integer|unique:Earthquake,earthquakeId',
            'locationId' => 'required|integer|exists:Location,locationId',
            'depth' => 'required|integer',
            'timestampId' => 'required|integer|exists:Timestamp,timestampId',
            'tsunami_potential' => 'required|boolean',
            'magnitude' => 'required|numeric',
            'affected_distance' => 'required|numeric',
        ];
    }
}