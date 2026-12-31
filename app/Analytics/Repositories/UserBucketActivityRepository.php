<?php

namespace App\Analytics\Repositories;

use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\UserBucketActivityDayDTO;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserBucketActivityRepository
{

    /**
     * @return Collection<int, UserBucketActivityDayDTO>
     */
    public function getActivity(int $user, UserAnalyticsCriteriaDTO $criteria): Collection
    {
        $temp = $this->queryActivity( $user,$criteria)
                ->map(
                    $this->mapActivityDay(...)
                );
        return $temp; 
        return $this->queryActivity($user, $criteria)
                ->map(
                    $this->mapActivityDay(...)
                );
    }


    private function queryActivity(int $user, UserAnalyticsCriteriaDTO $criteria
    ): Collection
    {
        return 
            DB::connection('bucket_connection')
            ->table('GESTIONTELEFONICA')
            ->selectRaw("
                CAST(FECHAGESTION AS DATE) AS fecha,
                COUNT(*) AS gestiones,
                MIN(FECHAGESTION) AS primera,
                MAX(FECHAGESTION) AS ultima
            ")
            ->where('GESTOR', $user)
            ->whereIn('ORIGEN', [1,5])
            ->whereBetween(
                'FECHAGESTION',
                [
                    $criteria->dateFrom->startOfDay()->format('Ymd h:i:s'),
                    $criteria->dateTo->endOfDay()->format('Ymd h:i:s')
                ]
            )
            ->groupByRaw("
                CAST(FECHAGESTION AS DATE)
            ")
            ->orderByRaw("
                CAST(FECHAGESTION AS DATE)
            ")
            ->get();
    }    


    private function mapActivityDay(object $row): UserBucketActivityDayDTO {

        return new UserBucketActivityDayDTO(

            date: CarbonImmutable::parse($row->fecha),

            gestiones: (int)$row->gestiones,

            firstActivity: CarbonImmutable::parse($row->primera),

            lastActivity: CarbonImmutable::parse($row->ultima)

        );

    }


}

