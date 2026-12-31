<?php

namespace App\Analytics\DTOs;

use Illuminate\Support\Collection;

final readonly class UserRankingDTO
{
    public function __construct(

        public Collection $top,

        public ?UserRankingItemDTO $current,

        public int $totalUsers

    ) {
    }
}