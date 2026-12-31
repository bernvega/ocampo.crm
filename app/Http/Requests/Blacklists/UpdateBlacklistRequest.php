<?php

namespace App\Http\Requests\Blacklists;

use Illuminate\Validation\Rule;

class UpdateBlacklistRequest extends StoreBlacklistRequest
{
    public function rules(): array
    {
        return [
            'type' => ['required', 'in:phone,account'],
            'value' => [
                'required',
                Rule::unique('Blacklists', 'value')->ignore($this->route('blacklist')),
            ],
            'comments' => ['required'],
        ];
    }
}
