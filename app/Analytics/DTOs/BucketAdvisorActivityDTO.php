<?php

namespace App\Analytics\DTOs;

final readonly class BucketAdvisorActivityDTO
{
    public function __construct(
        public int $userId,
        public string $name,
        public int $workedAccounts,
        public int $managements,
    ) {}
}