<?php

namespace App\Http\Requests\Buckets;

use Illuminate\Foundation\Http\FormRequest;

class StoreBucketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'description' => ['required', 'string'],
            'database' => ['required', 'string'],
            'titular' => ['required', 'string'],
            'folder' => ['required', 'string'],
            'color' => ['required', 'string', 'max:10'],
        ];
    }
}
