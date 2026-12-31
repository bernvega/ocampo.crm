<?php

namespace App\Analytics\DTOs\Charts;

use Carbon\CarbonImmutable;

final readonly class UserActivityChartPointDTO
{
    public function __construct(
        public CarbonImmutable $date,
        public string $key,        
        public string $label,
        public int|float $value,
        public ?string $tooltip = null        
    ) {
    }
}