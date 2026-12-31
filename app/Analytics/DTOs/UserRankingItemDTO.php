<?php

namespace App\Analytics\DTOs;

final readonly class UserRankingItemDTO
{
    public function __construct(

        public int $userId,

        public string $user,

        public int|float $value,

        public int $position,

        public bool $current

    ) {
    }
}