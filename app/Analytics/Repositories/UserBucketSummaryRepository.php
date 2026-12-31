<?php

namespace App\Analytics\Repositories;

use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\UserActivityDayDTO;
use App\Analytics\DTOs\UserBucketSummaryDTO;
use App\Analytics\DTOs\BucketCommentsDTO;
use Illuminate\Support\Facades\DB;

class UserBucketSummaryRepository
{

    public function getSummary(int $gestor, UserAnalyticsCriteriaDTO $filter): UserBucketSummaryDTO {

        $gestiones = $this->getGestiones( $gestor, $filter );

        $convenios = $this->getConvenios($gestor, $filter );

        $dias = $this->getDiasLaborados($gestor, $filter);

        return new UserBucketSummaryDTO(
            gestiones: $gestiones->gestiones,
            contactos: $gestiones->contactos,
            convenios: $convenios,
            diasLaborados: $dias
        );
    }


    private function getGestiones( int $gestor, UserAnalyticsCriteriaDTO $filter ): BucketCommentsDTO {

        $result = DB::connection('bucket_connection')

            ->table('GESTIONTELEFONICA as G')

            ->join('CODIGOSRESULTADO as CR', function ($join) {

                $join->on('G.CA', '=', 'CR.CA')
                    ->on('G.CR', '=', 'CR.CR');

            })

            ->where('G.GESTOR', $gestor)
            ->whereBetween(
                'G.FECHAGESTION',
                [
                    $filter->dateFrom->format('Ymd i:h:s'),
                    $filter->dateTo->format('Ymd h:i:s')
                ]
            )
            ->selectRaw("
                COUNT(*) AS gestiones,

                SUM(
                    CASE
                        WHEN CR.CONTACTO = 1
                        THEN 1
                        ELSE 0
                    END
                ) AS contactos
            ")

            ->first();

        return new BucketCommentsDTO(

            gestiones: (int) ($result->gestiones ?? 0),

            contactos: (int) ($result->contactos ?? 0)

        );

    }    

    private function getConvenios(int $gestor, UserAnalyticsCriteriaDTO $filter): int {

        return DB::connection('bucket_connection')
            ->table('CONVENIOS')
            ->where('GESTOR', $gestor)
            ->whereBetween(
                'FECHA',
                [
                    $filter->dateFrom->format('Ymd i:h:s'),
                    $filter->dateTo->format('Ymd h:i:s')
                ]
            )
            ->count();

    }

    private function getDiasLaborados( string $gestor, UserAnalyticsCriteriaDTO $filter): array {

        return DB::connection('bucket_connection')
            ->table('GESTIONTELEFONICA')
            ->where('GESTOR', $gestor)
            ->whereBetween(
                'FECHAGESTION',
                [
                    $filter->dateFrom->format('Ymd i:h:s'),
                    $filter->dateTo->format('Ymd h:i:s')
                ]
            )
            ->selectRaw("CONVERT(date, FECHAGESTION) AS fecha")
            ->distinct()
            ->pluck('fecha')
            ->map(fn($fecha) => (string)$fecha)
            ->toArray();
    }    

    public function getActivity(int $gestor, UserAnalyticsCriteriaDTO $criteria ): Collection {

        $rows = DB::connection('bucket_connection')

            ->table('GESTIONES')

            ->where('GESTOR', $gestor)

            ->whereBetween('FECHAGESTION', [
                $criteria->dateFrom,
                $criteria->dateTo
            ])

            ->selectRaw("
                CAST(FECHAGESTION AS DATE) AS fecha,

                COUNT(*) AS gestiones,

                MIN(FECHAGESTION) AS primera_gestion,

                MAX(FECHAGESTION) AS ultima_gestion
            ")

            ->groupByRaw("CAST(FECHAGESTION AS DATE)")

            ->orderBy('fecha')

            ->get();

        return $rows->map(function ($row) {

            return new UserActivityDayDTO(

                date: Carbon::parse($row->fecha),

                gestiones: (int)$row->gestiones,

                firstActivity: Carbon::parse($row->primera_gestion),

                lastActivity: Carbon::parse($row->ultima_gestion),

                workedMinutes: Carbon::parse($row->primera_gestion)
                    ->diffInMinutes(
                        Carbon::parse($row->ultima_gestion)
                    )

            );

        });

    }    
    
}