<?php

namespace App\Services\Blacklists;

use App\Contracts\PbxBlacklistGateway;
use App\Models\Blacklist;
use App\Models\Bucket;
use App\Repositories\Blacklists\BlacklistRepository;
use App\Repositories\Blacklists\BucketBlacklistRepository;
use App\Repositories\Buckets\BucketRepository;
use Illuminate\Database\Eloquent\Collection;

class BlacklistService
{
    public function __construct(
        private readonly BlacklistRepository $repository,
        private readonly BucketBlacklistRepository $bucketRepository,
        private readonly BucketRepository $buckets,
        private readonly PbxBlacklistGateway $pbxGateway
    ) {}

    public function all(): Collection
    {
        return $this->repository->all();
    }

    public function find(int $id): ?Blacklist
    {
        return $this->repository->findById($id);
    }

    public function findWithCreator(int $id): ?Blacklist
    {
        return $this->repository->findWithCreator($id);
    }

    public function create(array $data, int $userId): Blacklist
    {
        return $this->repository->create([
            'type' => $data['type'],
            'value' => $data['value'],
            'comments' => $data['comments'],
            'created_by' => $userId,
        ]);
    }

    public function delete(Blacklist $blacklist): bool
    {
        return $this->repository->delete($blacklist);
    }

    public function update(Blacklist $blacklist, array $data): Blacklist
    {
        return $this->repository->update($blacklist, [
            'type' => $data['type'],
            'value' => $data['value'],
            'comments' => $data['comments'],
        ]);
    }

    public function findInBucket(Blacklist $blacklist, Bucket $bucket): Collection
    {
        return $this->bucketRepository->find($blacklist, $bucket);
    }

    public function deleteFromBucket(Blacklist $blacklist, Bucket $bucket): int
    {
        return $this->bucketRepository->delete($blacklist, $bucket);
    }

    public function findAcrossBuckets(Blacklist $blacklist): array
    {
        $results = [];

        foreach ($this->buckets->all() as $bucket) {
            $results[$bucket->id] = $this->findInBucket($blacklist, $bucket);
        }

        return $results;
    }

    public function deleteAcrossBuckets(Blacklist $blacklist): array
    {
        $report = [
            'processed_buckets' => 0,
            'affected_buckets' => 0,
            'rows_affected' => 0,
            'errors' => [],
        ];

        foreach ($this->buckets->all() as $bucket) {
            try {
                $affected = $this->deleteFromBucket($blacklist, $bucket);
                $report['processed_buckets']++;
                $report['rows_affected'] += $affected;

                if ($affected > 0) {
                    $report['affected_buckets']++;
                }
            } catch (\Throwable $exception) {
                $report['errors'][] = [
                    'bucket_id' => $bucket->id,
                    'bucket' => $bucket->name,
                    'message' => $exception->getMessage(),
                ];
            }
        }

        return $report;
    }

    public function searchInPbx(Blacklist $blacklist): array
    {
        return $this->pbxGateway->searchPhone($blacklist->value);
    }

    public function deleteInPbx(Blacklist $blacklist): array
    {
        return $this->pbxGateway->blockPhone($blacklist->value);
    }
}
