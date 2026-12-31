<?php

namespace App\Analytics\Presenters\Contracts;

use App\Analytics\DTOs\Charts\ChartDTO;

interface ChartPresenter
{
    public function present(
        ChartDTO $chart
    ): array;
}