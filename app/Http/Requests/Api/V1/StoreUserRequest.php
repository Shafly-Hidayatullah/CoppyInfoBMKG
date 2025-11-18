<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'userId' => 'required|integer|unique:User,userId',
            'locationId' => 'nullable|integer|exists:Location,locationId',
            'timestampId' => 'nullable|integer|exists:Timestamp,timestampId',
        ];
    }
}