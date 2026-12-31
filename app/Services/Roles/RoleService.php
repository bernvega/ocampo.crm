<?php

namespace App\Services\Roles;

use App\Models\Role;
use App\Repositories\Roles\RoleRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RoleService
{
    public function __construct(private readonly RoleRepository $repository) {}

    public function paginate(int $perPage = 15): LengthAwarePaginator {
        return $this->repository->paginate(perPage: $perPage);
    }

    public function find(int $id): ?Role
    {
        return $this->repository->findById($id);
    }

    public function create(array $data,array $permissionIds = []): Role {
        return DB::transaction(function () use ($data, $permissionIds) {

            $role = $this->repository->create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
            ]);

            $role->permissions()->sync($permissionIds);

            return $role;
        });
    }

    public function update(Role $role, array $data, array $permissionIds = null): Role {
        return DB::transaction(function () use ($role,$data,$permissionIds) {

            $role = $this->repository->update(
                $role,
                [
                    'name' => $data['name'],
                    'slug' => Str::slug($data['name']),
                ]
            );


            if ($permissionIds !== null) {
                $role->permissions()->sync($permissionIds);
            }

            return $role;
        });
    }


    public function delete(Role $role): bool
    {
        if ($role->users()->exists()) {
            return false;
        }

        return $this->repository->delete($role);
    }
}