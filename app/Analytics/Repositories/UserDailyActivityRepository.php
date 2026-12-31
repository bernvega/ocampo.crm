<?php

namespace App\Analytics\Repositories;

use App\Analytics\DTOs\UserDailyDictamenDTO;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserDailyActivityRepository
{
    public function getActivity(int $bucketUserId,CarbonImmutable $date): ?object {

        [$dateFrom, $dateTo] = $this->dateRange($date);

        return DB::connection('bucket_connection')
            ->table('GESTIONTELEFONICA')
            ->selectRaw('
                COUNT(*) AS gestiones,
                MIN(FECHAGESTION) AS primera,
                MAX(FECHAGESTION) AS ultima
            ')
            ->where('GESTOR', $bucketUserId)
            ->whereBetween(
                'FECHAGESTION',
                [$dateFrom, $dateTo]
            )
            ->first();
    }

    public function getDictamens(int $bucketUserId,CarbonImmutable $date): Collection {

        [$dateFrom, $dateTo] = $this->dateRange($date);

        return DB::connection('bucket_connection')
            ->table('GESTIONTELEFONICA as G')
            ->join(
                'CODIGOSACCION as CA',
                'G.CA',
                '=',
                'CA.CACLAVE'
            )
            ->join('CODIGOSRESULTADO as CR', function ($join) {

                $join->on('G.CA', '=', 'CR.CA')
                     ->on('G.CR', '=', 'CR.CR');

            })
            ->selectRaw('
                G.CA AS actionCode,
                CA.CADESCRIBE AS actionDescription,
                G.CR AS resultCode,
                CR.DESCRIBE AS resultDescription,
                CR.CONTACTO AS contact,
                COUNT(*) AS total
            ')
            ->where('G.GESTOR', $bucketUserId)
            ->whereBetween(
                'G.FECHAGESTION',
                [$dateFrom, $dateTo]
            )
            ->groupBy(
                'G.CA',
                'CA.CADESCRIBE',
                'G.CR',
                'CR.DESCRIBE',
                'CR.CONTACTO'
            )
            ->orderByDesc('total')
            ->get()
            ->map(
                fn ($row) => new UserDailyDictamenDTO(
                    actionCode: (string) $row->actionCode,

                    actionDescription: (string) $row->actionDescription,

                    resultCode: (string) $row->resultCode,

                    resultDescription: (string) $row->resultDescription,

                    contact: (bool) $row->contact,

                    total: (int) $row->total
                )
            );
    }

    public function getHourlyActivity(int $bucketUserId,CarbonImmutable $date): Collection {

        [$dateFrom, $dateTo] = $this->dateRange($date);

        return DB::connection('bucket_connection')
            ->table('GESTIONTELEFONICA')
            ->selectRaw('
                DATEPART(HOUR, FECHAGESTION) AS hora,
                COUNT(*) AS gestiones
            ')
            ->where('GESTOR', $bucketUserId)
            ->whereBetween(
                'FECHAGESTION',
                [$dateFrom, $dateTo]
            )
            ->groupByRaw(
                'DATEPART(HOUR, FECHAGESTION)'
            )
            ->orderBy('hora')
            ->get();
    }

    public function getManagements(int $bucketUserId, CarbonImmutable $date): Collection {

        [$dateFrom, $dateTo] = $this->dateRange($date);
        $results = DB::connection('bucket_connection')
            ->table('GESTIONTELEFONICA AS GT')
            ->join('CLIENTES', 'CLIENTES.ID', 'GT.CLIENTE')
            ->join('CODIGOSRESULTADO AS CR', function ($join) {
                $join->on('GT.CA', '=', 'CR.CA')
                    ->on('GT.CR', '=', 'CR.CR');
            })
            ->select([
                'CLIENTES.CUENTA',
                'CLIENTES.NOMBRE',
                'GT.FECHAGESTION',
                'GT.GESTION',
                'GT.GESTOR',
                'GT.CA',
                'GT.CR',
                'GT.DICTAMEN',
                'GT.ORIGEN',
                'GT.ES',
                'CR.DESCRIBE',
                'CR.CONTACTO'
            ])
            ->where('GESTOR', $bucketUserId)
            ->whereIn('ORIGEN', [1,5])
            ->whereBetween(
                'FECHAGESTION',
                [$dateFrom->format('Ymd H:i:s'), $dateTo->format('Ymd H:i:s')]
            )
            ->orderBy('FECHAGESTION')
            ->get();
        return $results;
    }


    public function getAgreements(int $bucketUserId,CarbonImmutable $date): Collection {

        [$dateFrom, $dateTo] = $this->dateRange($date);

        return DB::connection('bucket_connection')
            ->table('CONVENIOS AS CV')
            ->join('CLIENTES AS C', 'C.ID','CV.CLIENTE')
            ->select([
                'CV.CLIENTE',
                'CV.NUMERO',
                'CV.SALDO',
                'CV.IMPORTE',
                'CV.PLAZO',
                'CV.FECHA',
                'CV.FECHAPAGO1',
                'CV.GESTOR',
                'CV.STATUS',
                'CV.CUENTA',
                'C.NOMBRE'
            ])
            ->where('GESTOR', $bucketUserId)
            ->where('C.ESTATUS','!=','BAJA')
            ->whereBetween(
                'FECHA',
                [$dateFrom->format('Ymd H:i:s'), $dateTo->format('Ymd H:i:s')]
            )
            ->orderBy('FECHA')
            ->get();
    }

    private function dateRange(CarbonImmutable $date): array {

        return [
            $date->startOfDay(),
            $date->endOfDay()
        ];
    }
}