<?php

namespace App\Analytics\Criteria;

use Carbon\CarbonImmutable;


final readonly class UserAnalyticsCriteriaDTO
{
    public function __construct(

        public CarbonImmutable $dateFrom,

        public CarbonImmutable $dateTo

    ) {
    }
}