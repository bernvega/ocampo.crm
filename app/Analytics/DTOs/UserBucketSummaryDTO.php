<?php

namespace App\Analytics\DTOs;

final readonly class UserBucketSummaryDTO
{
    public function __construct(
        public int $gestiones,
        public int $contactos,
        public int $convenios,
        public array $diasLaborados

    )
    {
    }
}