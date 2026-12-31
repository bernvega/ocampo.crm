<?php

namespace App\Services\Employees;

use App\Exceptions\EmployeeException;
use App\Models\Employee;
use App\Repositories\Employees\EmployeeRepository;
use App\Repositories\Users\UserRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EmployeeService
{
    public function __construct(
        private readonly EmployeeRepository $repository,
        private readonly UserRepository $userRepository
    ) {}

    /**
     * Obtener listado de usuarios.
     */
    public function paginate(int $perPage = 15, ?string $search = null, ?bool $active = true): LengthAwarePaginator
    {

        return $this->repository->paginate(
            perPage: $perPage,
            search: $search,
            active: $active,
        );
    }

    /**
     * Obtener empleado.
     */
    public function find(int $id): ?Employee
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Employee
    {
        return $this->repository->create([

            'employee_number' => $data['employee_number'],
            'first_name' => $data['first_name'],
            'first_last_name' => $data['first_last_name'],
            'second_last_name' => $data['second_last_name'],
            'rfc' => $data['rfc'],
            'curp' => $data['curp'],

            'phone' => $data['phone'],
            'mobile_phone' => $data['mobile_phone'],
            'email' => $data['email'],

            'street' => $data['street'],
            'exterior_number' => $data['exterior_number'],
            'interior_number' => $data['interior_number'],
            'delegation' => $data['delegation'],
            'city' => $data['city'],
            'state' => $data['state'],
            'postal_code' => $data['postal_code'],

            'birthdate' => $data['birthdate'],
            'hire_date' => $data['hire_date'],
            'notes' => $data['notes'],
            'status' => 'active',

        ]);
    }

    public function update(Employee $employee, array $data): Employee
    {
        return $this->repository->update($employee, [
            'employee_number' => $data['employee_number'],
            'first_name' => $data['first_name'],
            'first_last_name' => $data['first_last_name'],
            'second_last_name' => $data['second_last_name'],
            'rfc' => $data['rfc'],
            'curp' => $data['curp'],

            'phone' => $data['phone'],
            'mobile_phone' => $data['mobile_phone'],
            'email' => $data['email'],

            'street' => $data['street'],
            'exterior_number' => $data['exterior_number'],
            'interior_number' => $data['interior_number'],
            'delegation' => $data['delegation'],
            'city' => $data['city'],
            'state' => $data['state'],
            'postal_code' => $data['postal_code'],

            'birthdate' => $data['birthdate'],
            'hire_date' => $data['hire_date'],
            'notes' => $data['notes'],
        ]);
    }

    public function delete(Employee $employee): bool
    {
        if ($employee->user()->exists()) {
            throw new EmployeeException(
                'No se puede eliminar el empleado porque está asociado a un usuario del sistema.'
            );
        }

        return $this->repository->delete($employee);
    }

    public function search(string $search): Collection
    {
        return $search === ''
            ? $this->repository->active()
            : $this->repository->search($search);
    }

    public function assignUser(Employee $employee, int $userId): Employee
    {
        return $this->repository->assignUser($employee, $userId);
    }

    public function unassignUser(Employee $employee): Employee
    {
        return $this->repository->unassignUser($employee);
    }

    public function availableUsers(): Collection
    {
        return $this->userRepository->availableForEmployee();
    }

    public function availableForUser(): Collection
    {
        return $this->repository->availableForUser();
    }
}
