<?php

namespace App\Analytics\Calculators;

class ProductivityCalculator
{
    public function calculate(
        int $contactos,
        int $convenios
    ): float {

        if ($contactos == 0) {
            return 0;
        }

        return round(($convenios / $contactos) * 100, 2);
    }
}