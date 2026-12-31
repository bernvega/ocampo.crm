<?php

namespace App\Repositories\Blacklists;

use App\Models\Blacklist;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BlacklistRepository
{
    public function all(): Collection
    {
        return Blacklist::query()
            ->orderByDesc('created_at')
            ->get();
    }

    public function findById(int $id): ?Blacklist
    {
        return Blacklist::query()->find($id);
    }

    public function findWithCreator(int $id): ?Blacklist
    {
        return Blacklist::query()
            ->join('users', 'users.id', 'blacklists.created_by')
            ->select('blacklists.*', 'users.name')
            ->where('blacklists.id', $id)
            ->first();
    }

    public function create(array $data): Blacklist
    {
        return DB::transaction(fn () => Blacklist::create($data));
    }

    public function delete(Blacklist $blacklist): bool
    {
        return DB::transaction(fn () => (bool) $blacklist->delete());
    }

    public function update(Blacklist $blacklist, array $data): Blacklist
    {
        return DB::transaction(function () use ($blacklist, $data) {
            $blacklist->update($data);

            return $blacklist->refresh();
        });
    }
}
