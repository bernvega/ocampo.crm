<?php

namespace App\Services\Finder;

use App\Repositories\Buckets\BucketRepository;
use App\Repositories\Finder\ClientFinderRepository;
use Illuminate\Support\Collection;

class FinderService
{
    public function __construct(private readonly BucketRepository $bucketRepository, private readonly ClientFinderRepository $repository) {}

    public function findInBucket(int $bucketId, array $criteria): Collection
    {
        $bucket = $this->bucketRepository->findById($bucketId);

        if ($bucket === null) {
            return collect();
        }

        return $this->repository->findInBucket($bucket, $criteria);
    }
}
