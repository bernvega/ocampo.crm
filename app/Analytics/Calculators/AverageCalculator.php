<?php

namespace App\Analytics\Calculators;

class AverageCalculator
{
    public function calculate(
        int $total,
        int $dias
    ): float {

        if ($dias == 0) {
            return 0;
        }

        return round($total / $dias, 2);
    }
}