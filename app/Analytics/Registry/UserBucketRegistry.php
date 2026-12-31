<?php

namespace App\Analytics\Registry;

use App\Models\UserBucketAssignment;
use Illuminate\Support\Collection;

class UserBucketRegistry
{
    private Collection $bucketUserIndex;

    private Collection $userIndex;

    public function __construct(){
        $this->load();
    }

    private function load(): void
    {
        $this->bucketUserIndex = collect();
        $this->userIndex = collect();

        $assignments = UserBucketAssignment::query()
            ->select([
                'id',
                'user_id',
                'bucket_id',
                'bucket_user_id'
            ])
            ->get();

        foreach ($assignments as $assignment) {

            $key = $this->makeKey(
                $assignment->bucket_id,
                $assignment->bucket_user_id
            );

            $this->bucketUserIndex->put($key, $assignment);

            if (!$this->userIndex->has($assignment->user_id)) {

                $this->userIndex->put(
                    $assignment->user_id,
                    collect()
                );

            }

            $this->userIndex
                ->get($assignment->user_id)
                ->push($assignment);
        }
    }

    private function makeKey(
        int $bucketId,
        int $bucketUserId
    ): string {

        return "{$bucketId}:{$bucketUserId}";
    }

    /**
     * Obtiene el user_id del CRM.
     */
    public function userId(
        int $bucketId,
        int $bucketUserId
    ): ?int {

        $assignment = $this->bucketUserIndex->get(
            $this->makeKey(
                $bucketId,
                $bucketUserId
            )
        );

        return $assignment?->user_id;
    }

    /**
     * Obtiene el registro completo de asignación.
     */
    public function assignment(
        int $bucketId,
        int $bucketUserId
    ): ?UserBucketAssignment {

        return $this->bucketUserIndex->get(
            $this->makeKey(
                $bucketId,
                $bucketUserId
            )
        );
    }

    /**
     * Devuelve todas las asignaciones de un asesor.
     */
    public function assignments(
        int $userId
    ): Collection {

        return $this->userIndex->get(
            $userId,
            collect()
        );
    }

    /**
     * Devuelve los buckets asignados al asesor.
     */
    public function bucketIds(
        int $userId
    ): Collection {

        return $this->assignments($userId)
            ->pluck('bucket_id');
    }

    /**
     * Devuelve los ids de usuario del bucket.
     */
    public function bucketUserIds(
        int $userId
    ): Collection {

        return $this->assignments($userId)
            ->pluck('bucket_user_id');
    }

    /**
     * Indica si existe la asignación.
     */
    public function exists(
        int $bucketId,
        int $bucketUserId
    ): bool {

        return $this->bucketUserIndex->has(
            $this->makeKey(
                $bucketId,
                $bucketUserId
            )
        );
    }

    /**
     * Indica si el asesor pertenece a un bucket.
     */
    public function hasBucket(
        int $userId,
        int $bucketId
    ): bool {

        return $this->assignments($userId)
            ->contains(
                fn ($assignment) =>
                    $assignment->bucket_id === $bucketId
            );
    }

    /**
     * Obtiene la asignación de un asesor para un bucket.
     */
    public function bucketAssignment(
        int $userId,
        int $bucketId
    ): ?UserBucketAssignment {

        return $this->assignments($userId)
            ->first(
                fn ($assignment) =>
                    $assignment->bucket_id === $bucketId
            );
    }
}