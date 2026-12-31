<?php

namespace App\Repositories\Employees;

use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class EmployeeRepository
{
    public function paginate(int $perPage = 15, ?string $search = null, ?bool $active = null): LengthAwarePaginator
    {

        $query = Employee::query();
        if ($search !== null && $search !== '') {

            $query->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('first_last_name', 'like', "%{$search}%")
                    ->orWhere('second_last_name', 'like', "%{$search}%");
            });
        }

        if ($active) {
            $query->where('status', 'active');
        }

        return $query->paginate($perPage);
    }

    public function findById(int $id): ?Employee
    {
        return Employee::query()
            ->find($id);
    }

    public function create(array $data): Employee
    {
        return DB::transaction(fn () => Employee::create($data));
    }

    public function update(Employee $employee, array $data): Employee
    {
        return DB::transaction(function () use ($employee, $data) {
            $employee->update($data);

            return $employee->refresh();
        });
    }

    public function delete(Employee $employee): bool
    {
        return DB::transaction(fn () => (bool) $employee->delete());
    }

    public function search(string $search): Collection
    {
        return Employee::query()
            ->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('first_last_name', 'like', "%{$search}%")
                    ->orWhere('second_last_name', 'like', "%{$search}%");
            })
            ->where('status', 'active')
            ->orderBy('first_last_name')
            ->get();
    }

    public function active(): Collection
    {
        return Employee::query()
            ->where('status', 'active')
            ->orderBy('first_last_name')
            ->get();
    }

    public function availableForUser(): Collection
    {
        return Employee::query()
            ->whereDoesntHave('user')
            ->orderBy('first_last_name')
            ->get();
    }

    public function assignUser(Employee $employee, int $userId): Employee
    {
        return DB::transaction(function () use ($employee, $userId) {
            $employee->update(['user_id' => $userId]);

            return $employee->refresh();
        });
    }

    public function unassignUser(Employee $employee): Employee
    {
        return DB::transaction(function () use ($employee) {
            $employee->update(['user_id' => null]);

            return $employee->refresh();
        });
    }
}
