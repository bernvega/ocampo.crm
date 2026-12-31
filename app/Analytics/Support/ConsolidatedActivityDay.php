<?php

namespace App\Analytics\Support;

use App\Analytics\DTOs\UserBucketActivityDayDTO;
use Carbon\CarbonImmutable;

class ConsolidatedActivityDay
{
    public function __construct(
        public CarbonImmutable $date,
        public int $gestiones,
        public ?CarbonImmutable $firstActivity,
        public ?CarbonImmutable $lastActivity,
    ) {
    }

    public static function empty(CarbonImmutable $date): self
    {
        return new self(
            date: $date,
            gestiones: 0,
            firstActivity: null,
            lastActivity: null
        );
    }


    public function merge(UserBucketActivityDayDTO $day): void {

        $this->gestiones += $day->gestiones;

        if ($day->firstActivity->lt($this->firstActivity)) {
            $this->firstActivity = $day->firstActivity;
        }

        if ($day->lastActivity->gt($this->lastActivity)) {
            $this->lastActivity = $day->lastActivity;
        }
    }

    public function workedMinutes(): int
    {

        if ( $this->firstActivity === null || $this->lastActivity === null) {
            return 0;
        }

        return $this->firstActivity->diffInMinutes(
            $this->lastActivity
        );
    }

    public function workedHours(): string
    {
        $minutes = $this->workedMinutes();

        $hours = intdiv($minutes, 60);

        $remainingMinutes = $minutes % 60;

        return sprintf(
            '%02d:%02d',
            $hours,
            $remainingMinutes
        );
    }    

}