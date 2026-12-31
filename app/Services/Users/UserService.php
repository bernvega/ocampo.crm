<?php

namespace App\Services\Users;

use App\Models\User;
use App\Repositories\Users\UserRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
class UserService
{
    public function __construct(
        private readonly UserRepository $repository
    ) {
    }

    /**
     * Obtener listado de usuarios.
     */
    public function paginate(int $perPage = 15,?string $search = null, ?bool $authorized = null): LengthAwarePaginator {

        return $this->repository->paginate(
            perPage: $perPage,
            search: $search,
            authorized: $authorized
        );
    }

    /**
     * Obtener usuario.
     */
    public function find(int $id): ?User
    {
        return $this->repository->findById($id);
    }

    public function create( array $data, array $roleIds = [] ): User {

        return DB::transaction(function () use ( $data, $roleIds ) {

            $user = $this->repository->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'username' => $data['username'],
                'authorized' => false,
                'active' => 1,
                'password' => Hash::make($data['password']),
            ]);
            $user->roles()->sync($roleIds);

            return $user;
        });
    }

    public function update(User $user,array $data,array $roleIds = []): User {
        
        return DB::transaction(function () use ($user, $data, $roleIds) {
            $updateData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'username' => $data['username'],
            ];

            if (!empty($data['password'])) {
                $updateData['password'] = Hash::make(
                    $data['password']
                );
            }

            $user = $this->repository->update(
                $user,
                $updateData
            );

            $user->roles()->sync($roleIds);

            return $user;
        });
    }

    public function delete(User $user): bool
    {
        if ($user->employee()->exists()) {
            throw new EmployeeException(
                'No se puede eliminar el usuario porque está asociado a un empleado del sistema.'
            );
        }
        return $this->repository->delete($employee);
    }

    public function authorize(User $user): bool
    {
        return $this->repository->authorize($user);
    }

    public function assignments(User $user): Collection {
        return $this->repository->assignments($user);
    }
    


}