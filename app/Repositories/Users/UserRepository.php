<?php

namespace App\Repositories\Users;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserRepository
{
    /**
     * Obtener usuarios paginados.
     */
    public function paginate(int $perPage = 15, ?string $search = null, ?bool $authorized = null): LengthAwarePaginator
    {

        $query = User::query()
            ->with('roles')
            ->orderBy('name');

        if ($search !== null && $search !== '') {

            $query->where(function ($query) use ($search) {

                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");

            });
        }

        if ($authorized !== null) {
            $query->where('authorized', $authorized);
        }

        return $query->paginate($perPage);
    }

    /**
     * Buscar un usuario por ID.
     */
    public function findById(int $id): ?User
    {
        return User::query()
            ->with('roles')
            ->find($id);
    }

    /**
     * Crear usuario.
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Actualizar usuario.
     */
    public function update(User $user, array $data): User
    {
        $user->update($data);

        return $user->refresh();
    }

    /**
     * Eliminar usuario.
     */
    public function authorize(User $user): bool
    {
        $user->authorized = ! $user->isAuthorized();

        return $user->save();
    }

    public function assignments(User $user): Collection
    {
        $assignments = DB::table('buckets as b')
            ->leftJoin('user_bucket_assignments as aba', function ($join) use ($user) {
                $join->on('b.id', '=', 'aba.bucket_id')
                    ->where('aba.user_id', $user->id);
            })
            ->select(
                'b.id',
                'b.name',
                'b.description',
                DB::raw('
                    CASE
                        WHEN aba.id IS NULL THEN 0
                        ELSE 1
                    END AS assigned
                '),
                'aba.id as assignment_id',
                'aba.bucket_user_id',
                'aba.active'
            )
            ->orderBy('b.name')
            ->get();

        return $assignments;
    }

    public function availableForEmployee(): Collection
    {
        return User::query()
            ->whereDoesntHave('employee')
            ->orderBy('name')
            ->get();
    }
}
