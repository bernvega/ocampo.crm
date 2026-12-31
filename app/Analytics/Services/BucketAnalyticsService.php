<?php

namespace App\Analytics\Services;

use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\BucketSummaryDTO;
use App\Analytics\DTOs\BucketPaymentDayDTO;
use App\Analytics\Repositories\BucketSummaryRepository;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Carbon\CarbonImmutable;
use App\Models\UserBucketAssignment;

class BucketAnalyticsService
{
    public function __construct(
        protected ConfigDatabaseService $databaseService,
        protected BucketSummaryRepository $repository
    ) {}

    public function getSummary(Bucket $bucket,UserAnalyticsCriteriaDTO $filter): BucketSummaryDTO {

        $this->databaseService->setCurrentDatabase($bucket);

        $activeUsers = DB::table('user_bucket_assignments as uba')
            ->join('users as u', 'u.id', '=', 'uba.user_id')
            ->where('uba.bucket_id', $bucket->id)
            ->where('uba.active', UserBucketAssignment::STATUS_ACTIVE)
            ->where('u.active', 1)
            ->where('u.authorized', 1)
            ->count();

        $summary = $this->repository->getSummary($filter);

        return new BucketSummaryDTO(
            activeUsers: $activeUsers,
            assignedAccounts: $summary->assignedAccounts,
            representedBalance: $summary->representedBalance,
            totalPayments: $summary->totalPayments,
            managedAccounts: $summary->managedAccounts,
            unmanagedAccounts: $summary->unmanagedAccounts,
        );
    }

    public function getPaymentsByDay(
        Bucket $bucket,
        UserAnalyticsCriteriaDTO $filter
    ): Collection {
        $this->databaseService->setCurrentDatabase($bucket);

        $rows = $this->repository->getPaymentsByDay($filter)
            ->keyBy(fn ($row) => CarbonImmutable::parse($row->fecha)->format('Y-m-d'));
        $scheduledRows = $this->repository->getScheduledPaymentsByDay($filter)
            ->keyBy(fn ($row) => CarbonImmutable::parse($row->fecha)->format('Y-m-d'));

        $payments = collect();
        $current = $filter->dateFrom->startOfDay();
        $lastDay = $filter->dateTo->startOfDay();

        while ($current->lte($lastDay)) {
            $key = $current->format('Y-m-d');
            $payments->push(new BucketPaymentDayDTO(
                date: $current,
                amount: (float) ($rows->get($key)?->monto ?? 0),
                scheduledAmount: (float) ($scheduledRows->get($key)?->monto ?? 0),
            ));
            $current = $current->addDay();
        }

        return $payments;
    }
}
