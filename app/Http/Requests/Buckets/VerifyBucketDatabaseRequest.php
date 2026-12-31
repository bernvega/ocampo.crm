<?php

namespace App\Http\Requests\Buckets;

use Illuminate\Foundation\Http\FormRequest;

class VerifyBucketDatabaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'database' => ['required', 'string'],
        ];
    }
}
