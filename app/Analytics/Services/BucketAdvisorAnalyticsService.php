<?php

namespace App\Analytics\Services;

use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\BucketAdvisorActivityDTO;
use App\Analytics\DTOs\BucketAdvisorAgreementDTO;
use App\Analytics\DTOs\BucketAdvisorRankingDTO;
use App\Analytics\Repositories\BucketAdvisorRepository;
use App\Models\Bucket;
use App\Models\UserBucketAssignment;
use Illuminate\Support\Collection;

class BucketAdvisorAnalyticsService
{
    public function __construct(protected BucketAdvisorRepository $repository) {}

    public function getActivity(Bucket $bucket, UserAnalyticsCriteriaDTO $filter ): Collection {

        $rows = $this->repository->getActivity($filter);
        $assignments = $this->getAssignments($bucket);
        return $rows
            ->map(function ($row) use ($assignments) {

                $assignment = $assignments->get(
                    (int) $row->GESTOR
                );

                if (!$assignment || !$assignment->user) {
                    return null;
                }

                return new BucketAdvisorActivityDTO(
                    userId: $assignment->user->id,
                    name: $assignment->user->name,
                    workedAccounts: (int) $row->cuentas_trabajadas,
                    managements: (int) $row->gestiones,
                );
            })
            ->filter()
            ->values();
    }

    public function getAgreements(Bucket $bucket, UserAnalyticsCriteriaDTO $filter ): Collection {

        $rows = $this->repository->getAgreements($filter);

        $assignments = $this->getAssignments($bucket);

        return $rows
            ->map(function ($row) use ($assignments) {

                $assignment = $assignments->get(
                    (int) $row->GESTOR
                );

                if (!$assignment || !$assignment->user) {
                    return null;
                }

                return new BucketAdvisorAgreementDTO(
                    userId: $assignment->user->id,
                    name: $assignment->user->name,
                    agreements: (int) $row->convenios,
                    negotiatedAmount: (float) $row->monto_negociado,
                );
            })
            ->filter()
            ->values();
    }

    private function getAssignments(Bucket $bucket): Collection
    {
        return UserBucketAssignment::query()
            ->where('bucket_id', $bucket->id)
            ->where('active', UserBucketAssignment::STATUS_ACTIVE)
            ->with('user')
            ->get()
            ->keyBy('bucket_user_id');
    }

    public function getRanking(
        Bucket $bucket,
        UserAnalyticsCriteriaDTO $filter
    ): Collection {
        $activity = $this->getActivity($bucket, $filter)->keyBy('userId');
        $agreements = $this->getAgreements($bucket, $filter)->keyBy('userId');

        return $activity->keys()
            ->merge($agreements->keys())
            ->unique()
            ->map(function (int $userId) use ($activity, $agreements) {
                $activityItem = $activity->get($userId);
                $agreementItem = $agreements->get($userId);

                return new BucketAdvisorRankingDTO(
                    userId: $userId,
                    name: $activityItem?->name ?? $agreementItem->name,
                    agreements: $agreementItem?->agreements ?? 0,
                    negotiatedAmount: $agreementItem?->negotiatedAmount ?? 0,
                    workedAccounts: $activityItem?->workedAccounts ?? 0,
                    managements: $activityItem?->managements ?? 0,
                );
            })
            ->sortByDesc('negotiatedAmount')
            ->values();
    }
}
