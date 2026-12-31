<?php

namespace App\Analytics\DTOs\Charts;

use Illuminate\Support\Collection;

final readonly class UserChartSeriesDTO
{
    /**
     * @param Collection<int, ChartPointDTO> $points
     */
    public function __construct(
        public string $name,
        public Collection $points
    ) {
    }
}