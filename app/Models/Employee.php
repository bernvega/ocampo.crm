<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{

    protected $dateFormat = 'Y-m-d H:i:s';

    protected $table = "employees";
    protected $fillable = [
        'user_id',
        'employee_number',

        'first_name',
        'first_last_name',
        'second_last_name',

        'rfc',
        'curp',

        'mobile_phone',
        'phone',
        'email',

        'street',
        'exterior_number',
        'interior_number',
        'delegation',
        'city',
        'state',
        'postal_code',

        'birthdate',
        'hire_date',
        'termination_date',
        'status',
        'notes',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Ymd H:i:s');
    }

    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => "{$attributes['first_last_name']} {$attributes['second_last_name']} {$attributes['first_name']}",
        );
    }

    protected $casts = [
        'birthdate' => 'date',
        'hire_date' => 'date',
        'termination_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
}
