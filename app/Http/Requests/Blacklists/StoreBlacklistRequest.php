<?php

namespace App\Http\Requests\Blacklists;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlacklistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:phone,account'],
            'value' => ['required', 'unique:Blacklists,value'],
            'comments' => ['required'],
        ];
    }

    public function attributes(): array
    {
        return [
            'value' => 'Teléfono/Cuenta',
            'comments' => 'Comentarios',
        ];
    }
}
