<?php

namespace App\Analytics\Aggregators;

use App\Analytics\Calculators\AttendanceStatusCalculator;
use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\UserActivityDayDTO;
use App\Analytics\DTOs\UserActivityDTO;
use App\Analytics\DTOs\UserBucketActivityDayDTO;
use App\Analytics\DTOs\Charts\UserActivityChartPointDTO;
use App\Analytics\DTOs\Charts\UserChartSeriesDTO;
use App\Analytics\DTOs\Charts\ChartDTO;
use App\Analytics\Support\ConsolidatedActivityDay;
use Illuminate\Support\Collection;

class UserActivityAggregator
{
    /**
     * @var array<string, ConsolidatedActivityDay>
     */
    private array $days = [];

    public function __construct(
        private readonly AttendanceStatusCalculator $statusCalculator
    ) {
    }

    /**
     * @param Collection<int, UserBucketActivityDayDTO> $bucketDays
     */
    public function merge(Collection $bucketDays): void
    {
        foreach ($bucketDays as $day) {
            $this->addDay($day);
        }
    }



    public function build(UserAnalyticsCriteriaDTO $criteria): UserActivityDTO
    {
        $this->fillMissingDays($criteria);

        ksort($this->days);

        $attendance = collect();
        $chartPoints = collect();

        foreach ($this->days as $day) {
            $attendance->push(
                $this->createActivityDay($day)
            );

            $chartPoints->push(
                $this->createChartPoint($day)
            );
        }

        return new UserActivityDTO(

            chart: new ChartDTO(

                series: collect([
                    new UserChartSeriesDTO(
                        name: 'Gestiones',
                        points: $chartPoints
                    )
                ])

            ),
            attendance: $attendance
        );
    }

    private function fillMissingDays(UserAnalyticsCriteriaDTO $criteria): void
    {
        $date = $criteria->dateFrom;

        while ($date->lte($criteria->dateTo)) {

            $key = $date->toDateString();

            if (!isset($this->days[$key])) {

                $this->days[$key] = ConsolidatedActivityDay::empty(
                    $date
                );

            }

            $date = $date->addDay();

        }
    }


    private function createChartPoint(ConsolidatedActivityDay $day): UserActivityChartPointDTO {

        return new UserActivityChartPointDTO(
            date: $day->date,
            key: $day->date->toDateString(),            
            label: $day->date->translatedFormat('d M'),
            value: $day->gestiones,
            tooltip: $day->date->translatedFormat('d \\d\\e F')            
        );
    }



    private function addDay(UserBucketActivityDayDTO $day): void
    {
        $key = $day->key();

        if (!isset($this->days[$key])) {

            $this->days[$key] = new ConsolidatedActivityDay(
                date: $day->date,
                gestiones: $day->gestiones,
                firstActivity: $day->firstActivity,
                lastActivity: $day->lastActivity
            );

            return;
        }

        $this->days[$key]->merge($day);
    }

    private function createActivityDay(ConsolidatedActivityDay $day): UserActivityDayDTO {

        $workedMinutes = $day->workedMinutes();
        return new UserActivityDayDTO(
            date: $day->date,
            gestiones: $day->gestiones,
            firstActivity: $day->firstActivity,
            lastActivity: $day->lastActivity,
            workedMinutes: $workedMinutes,
            attendanceStatus: $this->statusCalculator
                ->calculate($workedMinutes),
        );
    }
}