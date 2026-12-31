<?php

namespace App\Analytics\DTOs;

use Carbon\CarbonImmutable;

final readonly class BucketPaymentDayDTO
{
    public function __construct(
        public CarbonImmutable $date,
        public float $amount,
        public float $scheduledAmount = 0,
    ) {}
}
