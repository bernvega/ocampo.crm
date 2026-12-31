<?php

namespace App\Http\Requests\Blacklists;

use Illuminate\Foundation\Http\FormRequest;

class BlacklistBucketActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'blacklist_id' => ['required', 'integer', 'exists:Blacklists,id'],
        ];
    }
}
