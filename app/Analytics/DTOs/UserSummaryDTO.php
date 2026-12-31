<?php

namespace App\Analytics\DTOs;

final readonly class UserSummaryDTO
{
    public function __construct(

        public int $comments,

        public float $dailyAverage,

        public int $agreements,

        public int $contacts,

        public float $productivity

    ) {
    }
}