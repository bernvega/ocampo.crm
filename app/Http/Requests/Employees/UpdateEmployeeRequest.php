<?php

namespace App\Http\Requests\Employees;

use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends StoreEmployeeRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'employee_number' => [
                'required',
                'string',
                Rule::unique('employees', 'employee_number')->ignore($this->route('user')),
            ],
        ]);
    }
}
