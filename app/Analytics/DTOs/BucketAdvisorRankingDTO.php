<?php

namespace App\Analytics\DTOs;

final readonly class BucketAdvisorRankingDTO
{
    public function __construct(
        public int $userId,
        public string $name,
        public int $agreements,
        public float $negotiatedAmount,
        public int $workedAccounts,
        public int $managements,
    ) {}
}
