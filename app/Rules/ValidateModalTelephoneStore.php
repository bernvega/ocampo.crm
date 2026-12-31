<?php

namespace App\Rules;

use App\Support\BucketContext;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidateModalTelephoneStore implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */

    protected int $id;

    public function __construct($id)
    {
        $this->id = $id;
    }    

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $bucket = BucketContext::get();
        $exists = BucketContext::db()
            ->table('TELEFONOSCLIENTES')
            ->where('CLIENTE', $this->id)
            ->where('TELEFONO', $value)
            ->exists();
        if ($exists) {
            $fail('El :attribute ' . $value .' ya existe.');
        }        
    }
}
