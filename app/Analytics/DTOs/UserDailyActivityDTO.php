<?php

namespace App\Analytics\DTOs;

use App\Analytics\DTOs\UserDailySummaryDTO;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final readonly class UserDailyActivityDTO
{
    /**
     * @param Collection<int, UserDailyManagementDTO> $managements
     * @param Collection<int, UserDailyDictamenDTO> $dictamens
     * @param Collection<int, UserDailyHourlyActivityDTO> $hourlyActivity
     */
    public function __construct(
        public int $userId,

        public string $userName,

        public CarbonImmutable $date,

        public ?UserDailySummaryDTO $summary,

        public Collection $managements,

        public Collection $agreements,        

        public Collection $dictamens,

        public Collection $hourlyActivity
    ) {
    }
}