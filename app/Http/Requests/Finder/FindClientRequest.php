<?php

namespace App\Http\Requests\Finder;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class FindClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bucket' => ['required', 'integer', 'exists:buckets,id'],
            'name' => ['nullable', 'string', 'min:5', 'max:60'],
            'phone' => ['nullable', 'string', 'min:8', 'max:20'],
            'email' => ['nullable', 'string', 'min:5', 'max:60'],
            'includeinactive' => ['nullable', 'boolean'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Error de validación.',
            'errors' => $validator->errors(),
        ], 200));
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->filled('name') && ! $this->filled('phone') && ! $this->filled('email')) {
                $validator->errors()->add('search', 'Ingrese al menos un criterio de búsqueda.');
            }
        });
    }
}
