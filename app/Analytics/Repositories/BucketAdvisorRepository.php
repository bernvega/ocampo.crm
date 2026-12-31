<?php

namespace App\Analytics\Repositories;

use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BucketAdvisorRepository
{
    public function getActivity( UserAnalyticsCriteriaDTO $filter ): Collection {
        return DB::connection('bucket_connection')
            ->table('GESTIONTELEFONICA')
            ->whereBetween(
                'FECHAGESTION',
                [
                    $filter->dateFrom->format('Ymd H:i:s'),
                    $filter->dateTo->format('Ymd H:i:s')
                ]
            )
            ->whereIn('ORIGEN',[1,5])
            ->selectRaw('
                GESTOR,
                COUNT(*) AS gestiones,
                COUNT(DISTINCT CLIENTE) AS cuentas_trabajadas
            ')
            ->groupBy('GESTOR')
            ->orderByDesc('gestiones')
            ->get();
    }

    public function getAgreements(UserAnalyticsCriteriaDTO $filter): Collection {
        return DB::connection('bucket_connection')
            ->table('CONVENIOS')
            ->whereBetween(
                'FECHA',
                [
                    $filter->dateFrom->format('Ymd H:i:s'),
                    $filter->dateTo->format('Ymd H:i:s')
                ]
            )
            ->selectRaw('
                GESTOR,
                COUNT(*) AS convenios,
                SUM(IMPORTE) AS monto_negociado
            ')
            ->groupBy('GESTOR')
            ->orderByDesc('monto_negociado')
            ->orderByDesc('convenios')
            ->get();
    }
}
