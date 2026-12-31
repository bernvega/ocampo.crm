<?php

namespace App\Analytics\Repositories;

use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\DTOs\BucketSummaryDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BucketSummaryRepository
{
    public function getPaymentsByDay(
        UserAnalyticsCriteriaDTO $filter
    ): Collection {
        return DB::connection('bucket_connection')
            ->table('PAGOS')
            ->whereBetween(
                'FECHAPAGO',
                [
                    $filter->dateFrom->format('Ymd H:i:s'),
                    $filter->dateTo->format('Ymd H:i:s'),
                ]
            )
            ->selectRaw('CAST(FECHAPAGO AS DATE) AS fecha, SUM(MONTOPAGO) AS monto')
            ->groupByRaw('CAST(FECHAPAGO AS DATE)')
            ->orderBy('fecha')
            ->get();
    }

    public function getScheduledPaymentsByDay(
        UserAnalyticsCriteriaDTO $filter
    ): Collection {
        return DB::connection('bucket_connection')
            ->table('DETALLECONVENIOS as DC')
            ->join('CONVENIOS as C', function ($join) {
                $join->on('C.CLIENTE', '=', 'DC.CLIENTE')
                    ->on('C.NUMERO', '=', 'DC.NUMERO');
            })
            ->whereBetween(
                'DC.FECHAPAGO',
                [
                    $filter->dateFrom->format('Ymd H:i:s'),
                    $filter->dateTo->format('Ymd H:i:s'),
                ]
            )
            ->selectRaw('CAST(DC.FECHAPAGO AS DATE) AS fecha, SUM(DC.MONTOPAGO) AS monto')
            ->groupByRaw('CAST(DC.FECHAPAGO AS DATE)')
            ->orderBy('fecha')
            ->get();
    }

    public function getSummary(
        UserAnalyticsCriteriaDTO $filter
    ): BucketSummaryDTO {

        $connection = DB::connection('bucket_connection');

        $assignedAccounts = $connection
            ->table('CLIENTES')
            ->where('ESTATUS','!=', 'BAJA')
            ->count();

        $representedBalance = $connection
            ->table('CLIENTES')
            ->where('ESTATUS','!=', 'BAJA')
            ->sum('SALDOACTUAL');

        $totalPayments = $connection
            ->table('PAGOS')
            ->whereBetween(
                'FECHAPAGO',
                [
                    $filter->dateFrom->format('Ymd H:i:s'),
                    $filter->dateTo->format('Ymd H:i:s'),
                ]
            )
            ->sum('MONTOPAGO');

        $managedAccounts = $connection
            ->table('GESTIONTELEFONICA')
            ->join('CLIENTES','CLIENTES.ID','GESTIONTELEFONICA.CLIENTE')
            ->whereBetween(
                'FECHAGESTION',
                [
                    $filter->dateFrom->format('Ymd H:i:s'),
                    $filter->dateTo->format('Ymd H:i:s'),
                ]
            )
            ->distinct()
            ->count('CLIENTES.ID');

        $unmanagedAccounts = $connection
            ->table('CLIENTES as C')
            ->where('ESTATUS','!=', 'BAJA')
            ->whereNotExists(function ($query) use (
                $connection,
                $filter
            ) {
                $query
                    ->select(DB::raw(1))
                    ->from('GESTIONTELEFONICA as G')
                    ->whereColumn(
                        'G.CLIENTE',
                        'C.ID'
                    )
                    ->whereBetween(
                        'G.FECHAGESTION',
                        [
                            $filter->dateFrom->format('Ymd H:i:s'),
                            $filter->dateTo->format('Ymd H:i:s')
                        ]
                    );
            })
            ->count();

        return new BucketSummaryDTO(
            activeUsers: 0,
            assignedAccounts: (int) $assignedAccounts,
            representedBalance: (float) $representedBalance,
            totalPayments: (float) $totalPayments,
            managedAccounts: (int) $managedAccounts,
            unmanagedAccounts: (int) $unmanagedAccounts,
        );
    }
}
