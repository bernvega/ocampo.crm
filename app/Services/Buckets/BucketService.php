<?php

namespace App\Services\Buckets;

use App\Models\Bucket;
use App\Repositories\Buckets\BucketRepository;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class BucketService
{
    public function __construct(
        private readonly BucketRepository $repository
    ) {}

    public function all(): EloquentCollection
    {
        return $this->repository->all();
    }

    public function find(int $id): ?Bucket
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Bucket
    {
        return $this->repository->create([
            'name' => $data['name'],
            'description' => $data['description'],
            'titular' => $data['titular'],
            'color' => $data['color'],
            'folder' => $data['folder'],
            'database' => $data['database'],
            'active' => false,
            'verifyed' => false,
        ]);
    }

    public function update(Bucket $bucket, array $data): Bucket
    {
        $updateData = [
            'name' => $data['name'],
            'description' => $data['description'],
            'titular' => $data['titular'],
            'color' => $data['color'],
            'folder' => $data['folder'],
            'database' => $data['database'],
        ];

        if ($bucket->database !== $data['database']) {
            $updateData['verifyed'] = false;
        }

        return $this->repository->update($bucket, $updateData);
    }

    public function delete(Bucket $bucket): bool
    {
        return $this->repository->delete($bucket);
    }

    public function listBasic(): Collection
    {
        return $this->repository->listBasic();
    }

    public function listWithMetrics(): Collection
    {
        return $this->repository->listWithMetrics();
    }

    public function verifyDatabase(string $database): array
    {
        return $this->repository->testConnection($database);
    }
}
