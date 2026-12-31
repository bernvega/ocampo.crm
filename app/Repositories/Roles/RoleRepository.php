<?php

namespace App\Repositories\Roles;

use App\Models\Role;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoleRepository
{
    public function paginate(int $perPage = 15, ?string $search = null): LengthAwarePaginator {

        $query = Role::query()
            ->withCount('users')
            ->orderBy('name');

        return $query->paginate($perPage);
    }

    public function findById(int $id): ?Role
    {

        return Role::query()
            ->with([
                'users',
                'permissions',
            ])
            ->find($id);
    }

    public function create(array $data): Role
    {
        return Role::create($data);
    }

    public function update(Role $role, array $data): Role
    {
        $role->update($data);
        return $role->refresh();
    }

    public function delete(Role $role): bool
    {
        return (bool) $role->delete();
    }
}