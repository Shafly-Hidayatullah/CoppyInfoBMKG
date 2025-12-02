<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTimestampRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'year' => 'sometimes|required|integer',
            'month' => 'sometimes|required|integer|min:1|max:12',
            'day' => 'sometimes|required|integer|min:1|max:31',
            'hour' => 'sometimes|required|integer|min:0|max:23',
            'minute' => 'sometimes|required|integer|min:0|max:59',
            'second' => 'sometimes|required|integer|min:0|max:59',
        ];
    }
}