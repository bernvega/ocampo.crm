<?php

namespace App\Analytics\DTOs;

use Carbon\CarbonImmutable;

final readonly class UserDailyAgreementDTO
{
    public function __construct(
        public int $bucketId,

        public int $bucketUserId,

        public string $bucketName,

        public int $clientId,

        public string $clientName,

        public int $number,

        public string $account,

        public float $balance,

        public float $amount,

        public int $term,

        public CarbonImmutable $date,

        public ?CarbonImmutable $firstPaymentDate,

        public string $status
    ) {
    }
}