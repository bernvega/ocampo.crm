<?php

namespace App\Analytics\DTOs;

use App\Analytics\DTOs\ChartPointDTO;
use App\Analytics\DTOs\Charts\ChartDTO;
use Illuminate\Support\Collection;

final readonly class UserActivityDTO
{
    public function __construct(

        public ChartDTO $chart,

        public Collection $attendance

    ) {
    }
}