<?php

namespace App\Analytics\DTOs;

final readonly class UserBucketRankingItemDTO
{
    public function __construct(
        /**
         * Id del bucket.
         */
        public int $bucketId,

        /**
         * Id del usuario dentro del bucket.
         */
        public int $bucketUserId,

        /**
         * Valor de la métrica.
         */
        public int|float $value
    ) {
    }
}