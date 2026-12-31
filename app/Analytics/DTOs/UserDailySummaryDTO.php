<?php

namespace App\Analytics\DTOs;

use Carbon\CarbonImmutable;

final readonly class UserDailySummaryDTO
{
    public function __construct(
        public int $gestiones,

        public int $cuentas,
        
        public int $contactos,
        
        public int $convenios,

        public float $saldo,

        public float $importe,
        
        public float $productividad,        

        public ?CarbonImmutable $firstActivity,

        public ?CarbonImmutable $lastActivity,

        public int $workedMinutes
    ) {
    }

    public function workedHours(): float
    {
        return round($this->workedMinutes / 60, 2);
    }
}