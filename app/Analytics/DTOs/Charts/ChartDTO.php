<?php

namespace App\Analytics\DTOs\Charts;

use Illuminate\Support\Collection;

final readonly class ChartDTO
{
    /**
     * @param Collection<int, ChartSeriesDTO> $series
     */
    public function __construct(
        public Collection $series
    ) {
    }
}