<?php

namespace App\Analytics\Support;

class UserConsolidatedRankingItem
{
    public function __construct(public int $userId,public int $value = 0) {
    }

    public function add(int $value): void
    {
        $this->value += $value;
    }
}