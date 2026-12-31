<?php

namespace App\Analytics\Services;

use App\Analytics\Aggregators\UserRankingAggregator;
use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\UserRankingDTO;
use App\Analytics\Enums\RankingMetric;
use App\Analytics\Registry\UserBucketRegistry;
use App\Analytics\Repositories\BucketRankingRepository;
use App\Models\Bucket;
use App\Models\User;
use App\Services\ConfigDatabaseService;
use Illuminate\Support\Collection;
use Throwable;

class UserRankingService
{
    public function __construct(protected ConfigDatabaseService $databaseService, private readonly BucketRankingRepository $repository,private readonly UserBucketRegistry $registry) {
    }

    public function getRanking(User $currentUser,RankingMetric $metric,UserAnalyticsCriteriaDTO $criteria): UserRankingDTO {

        $aggregator = new UserRankingAggregator($this->registry);

        $buckets = Bucket::query()->get();

        foreach ($buckets as $bucket) {
            //try {

                $this->databaseService->setCurrentDatabase($bucket);
                $items = $this->repository->getRanking(
                    bucketId: $bucket->id,
                    metric: $metric,
                    criteria: $criteria
                );

                $aggregator->merge($items);

            // } catch (Throwable $e) {
            //     report($e);
            //     continue;
            // }
        }

        $users = User::query()
            ->select([
                'id',
                'name',
                'username',
                'email',
            ])
            ->get()
            ->keyBy('id');

        return $aggregator->build(
            currentUserId: $currentUser->id,
            users: $users
        );
    }
}