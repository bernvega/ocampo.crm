<?php

namespace App\Http\Requests\Employees;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_number' => ['required', 'string', 'max:255', 'unique:employees'],
            'first_name' => ['required'],
            'first_last_name' => ['required'],
            'second_last_name' => ['required'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'rfc' => ['nullable', 'string'],
            'curp' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
            'mobile_phone' => ['nullable', 'string'],
            'street' => ['nullable', 'string'],
            'exterior_number' => ['nullable', 'string'],
            'interior_number' => ['nullable', 'string'],
            'delegation' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'state' => ['nullable', 'string'],
            'postal_code' => ['nullable', 'string'],
            'birthdate' => ['required'],
            'hire_date' => ['required'],
            'notes' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return self::attributeNames();
    }

    public static function attributeNames(): array
    {
        return [
            'employee_number' => 'Número de empleado',
            'first_name' => 'Nombre',
            'first_last_name' => 'Apellido paterno',
            'second_last_name' => 'Apellido materno',
            'rfc' => 'RFC',
            'curp' => 'CURP',
            'birthdate' => 'Fecha de nacimiento',
            'mobile_phone' => 'Celular',
            'phone' => 'Teléfono fijo',
            'email' => 'Correo electrónico',
            'street' => 'Calle',
            'exterior_number' => 'Número exterior',
            'interior_number' => 'Número interior',
            'delegation' => 'Delegación',
            'city' => 'Ciudad',
            'state' => 'Estado',
            'postal_code' => 'Código postal',
        ];
    }
}
