<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'locationId' => 'sometimes|nullable|integer|exists:Location,locationId',
            'timestampId' => 'sometimes|nullable|integer|exists:Timestamp,timestampId',
        ];
    }
}