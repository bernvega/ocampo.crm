<?php

namespace App\Analytics\DTOs;

use Carbon\CarbonImmutable;

final readonly class UserDailyManagementDTO
{
    public function __construct(
        public int $bucketId,

        public string $bucketName,

        public int $bucketUserId,

        public string $account,

        public string $clientName,

        public CarbonImmutable $date,

        public string $comment,

        public string $actionCode,
        
        public string $resultCode,

        public string $resultDescription,
        
        public string $contact,
        
        public string $inout,

        public int $source

    ) {
    }
}