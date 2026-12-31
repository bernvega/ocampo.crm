<?php

namespace App\Analytics\Repositories;

use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\UserBucketRankingItemDTO;
use App\Analytics\DTOs\UserRankingItemDTO;
use App\Analytics\Enums\RankingMetric;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BucketRankingRepository
{
    /**
     * Obtiene una métrica de ranking del bucket actualmente conectado.
     *
     * @return Collection<int, UserBucketRankingItemDTO>
     */
    public function getRanking(int $bucketId, RankingMetric $metric, UserAnalyticsCriteriaDTO $criteria): Collection {

        return match ($metric) {

            RankingMetric::Convenios =>
                $this->getConvenios(
                    $bucketId,
                    $criteria
                ),

            RankingMetric::Gestiones =>
                $this->getGestiones(
                    $bucketId,
                    $criteria
                ),

            RankingMetric::Contactos =>
                $this->getContactos(
                    $bucketId,
                    $criteria
                ),

            RankingMetric::Productividad =>
                $this->getProductividad(
                    $bucketId,
                    $criteria
                ),

            default => collect(),

        };
    }

    private function getConvenios(int $bucketId, UserAnalyticsCriteriaDTO $criteria): Collection {

        $rows = DB::connection('bucket_connection')
            ->table('CONVENIOS')
            ->selectRaw('
                GESTOR,
                COUNT(*) AS VALUE
            ')
            ->whereBetween(
                'FECHA',
                [
                    $criteria->dateFrom->startOfDay()->format('Ymd h:i:s'),
                    $criteria->dateTo->endOfDay()->format('Ymd h:i:s')
                ]
            )
            ->groupBy('GESTOR')
            ->get();

        return $this->buildRankingItems($bucketId,$rows);
    }

    private function getGestiones(int $bucketId,UserAnalyticsCriteriaDTO $criteria): Collection {

        $rows = DB::connection('bucket_connection')
            ->table('GESTIONTELEFONICA')
            ->selectRaw('
                GESTOR,
                COUNT(*) AS VALUE
            ')
            ->whereBetween(
                'FECHAGESTION',
                [
                    $criteria->dateFrom,
                    $criteria->dateTo
                ]
            )
            ->groupBy('GESTOR')
            ->get();

        return $this->mapRows(
            $bucketId,
            $rows
        );
    }

    private function getContactos(int $bucketId, UserAnalyticsCriteriaDTO $criteria): Collection {

        $rows = DB::connection('bucket_connection')
            ->table('GESTIONES as G')
            ->join('CODIGOSRESULTADO as CR', function ($join) {

                $join->on('G.CA', '=', 'CR.CA')
                     ->on('G.CR', '=', 'CR.CR');

            })
            ->selectRaw('
                G.GESTOR,
                COUNT(*) AS VALUE
            ')
            ->whereBetween(
                'G.FECHAGESTION',
                [
                    $criteria->dateFrom,
                    $criteria->dateTo
                ]
            )
            ->where('CR.CONTACTO', 1)
            ->groupBy('G.GESTOR')
            ->get();

        return $this->mapRows(
            $bucketId,
            $rows
        );
    }

    private function getProductividad( int $bucketId,UserAnalyticsCriteriaDTO $criteria): Collection {

        return collect();

    }

    private function buildRankingItems(int $bucketId, Collection $rows ): Collection {
        return $rows->map(

            fn ($row) => new UserBucketRankingItemDTO(
                bucketId: $bucketId,
                bucketUserId: (int) $row->GESTOR,
                value: (int) $row->VALUE
            )

        );
    }


}