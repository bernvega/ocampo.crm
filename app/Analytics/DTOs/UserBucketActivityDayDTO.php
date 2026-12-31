<?php

namespace App\Analytics\DTOs;

use Carbon\Carbon;
use Carbon\CarbonImmutable;

final readonly class UserBucketActivityDayDTO
{

    public function __construct(
        public CarbonImmutable $date,
        public int $gestiones,
        public CarbonImmutable $firstActivity,
        public CarbonImmutable $lastActivity,
    ) {
    }

    public function key(): string
    {
        return $this->date->toDateString();
    }

}