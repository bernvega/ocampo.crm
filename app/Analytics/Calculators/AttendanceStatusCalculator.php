<?php

namespace App\Analytics\Calculators;

class AttendanceStatusCalculator
{
    public function calculate(int $workedMinutes): string {

        $requiredMinutes = 420;

        if ($workedMinutes >= $requiredMinutes) {
            return 'success';
        }

        if (($requiredMinutes - $workedMinutes) <= 180) {
            return 'warning';
        }

        return 'danger';

    }
}