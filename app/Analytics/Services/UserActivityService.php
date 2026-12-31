<?php

namespace App\Analytics\Services;

use App\Analytics\Aggregators\UserActivityAggregator;
use App\Analytics\Calculators\AttendanceStatusCalculator;
use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\UserActivityDTO;
use App\Analytics\Repositories\UserBucketActivityRepository;
use App\Analytics\Support\ConsolidatedActivityDay;
use App\Models\User;
use App\Services\ConfigDatabaseService;

class UserActivityService
{
    public function __construct(
        private readonly UserBucketActivityRepository $repository,
        private readonly ConfigDatabaseService $databaseService,
        private readonly AttendanceStatusCalculator $attendanceStatusCalculator,
    ) {
    }

    public function getActivity(User $user, UserAnalyticsCriteriaDTO $criteria): UserActivityDTO {

        $user->loadMissing([
            'bucketAssignments.bucket'
        ]);

        $aggregator = new UserActivityAggregator($this->attendanceStatusCalculator);

        foreach ($user->bucketAssignments as $assignment) {
            $this->databaseService->setCurrentDatabase($assignment->bucket);
            $activity = $this->repository->getActivity(user: $assignment->bucket_user_id,criteria: $criteria);
            $aggregator->merge($activity);
        }
        return $aggregator->build($criteria);
    }

    private function fillMissingDays(UserAnalyticsCriteriaDTO $criteria): void
    {
        $date = $criteria->dateFrom;

        while ($date->lte($criteria->dateTo)) {
            $key = $date->toDateString();
            if (!isset($this->days[$key])) {
                $this->days[$key] = ConsolidatedActivityDay::empty(
                    $date
                );
            }
            $date = $date->addDay();
        }
    }

}