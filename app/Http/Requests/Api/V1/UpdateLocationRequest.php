<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLocationRequest extends FormRequest
{
    public function authorize(): bool { return true; } // Izinkan

    public function rules(): array
    {
        return [
            'province' => 'sometimes|required|string|max:100',
            'city' => 'sometimes|required|string|max:100',
            'district' => 'sometimes|required|string|max:100',
            'latitude' => 'sometimes|required|string|max:50',
            'longitude' => 'sometimes|required|string|max:50',
        ];
    }
}