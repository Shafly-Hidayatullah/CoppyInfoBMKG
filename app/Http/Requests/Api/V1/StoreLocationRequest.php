<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocationRequest extends FormRequest
{
    public function authorize(): bool { return true; } // Izinkan

    public function rules(): array
    {
        return [
            'locationId' => 'required|integer|unique:Location,locationId',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'latitude' => 'required|string|max:50',
            'longitude' => 'required|string|max:50',
        ];
    }
}