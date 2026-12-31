<?php

namespace App\Analytics\DTOs;

final readonly class BucketCommentsDTO
{
    public function __construct(
        public int $gestiones,
        public int $contactos
    ) {
    }
}