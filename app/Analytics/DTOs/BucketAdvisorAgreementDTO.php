<?php

namespace App\Analytics\DTOs;

final readonly class BucketAdvisorAgreementDTO
{
    public function __construct(
        public int $userId,
        public string $name,
        public int $agreements,
        public float $negotiatedAmount,
    ) {}
}