<?php

namespace App\Rules;

use App\Support\BucketContext;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidateModalEmailStore implements ValidationRule
{

    protected int $id;

    public function __construct($id)
    {
        $this->id = $id;
    }    

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $bucket = BucketContext::get();
        $exists = BucketContext::db()
            ->table('EMAILS')
            ->where('ClienteID', $this->id)
            ->where('Email', $value)
            ->exists();
        if ($exists) {
            $fail('El :attribute capturado ya existe.');
        }        
    }
}
