<?php

namespace App\Analytics\DTOs;

final readonly class BucketSummaryDTO
{
    public function __construct(
        public int $activeUsers,
        public int $assignedAccounts,
        public float $representedBalance,
        public float $totalPayments,
        public int $managedAccounts,
        public int $unmanagedAccounts,
    ) {}

    public function managementPercentage(): float
    {
        if ($this->assignedAccounts === 0) {
            return 0;
        }

        return round(
            ($this->managedAccounts / $this->assignedAccounts) * 100,
            2
        );
    }

    public function unmanagedPercentage(): float
    {
        if ($this->assignedAccounts === 0) {
            return 0;
        }

        return round(
            ($this->unmanagedAccounts / $this->assignedAccounts) * 100,
            2
        );
    }
}
