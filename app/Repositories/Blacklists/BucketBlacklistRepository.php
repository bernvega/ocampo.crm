<?php

namespace App\Repositories\Blacklists;

use App\Models\Blacklist;
use App\Models\Bucket;
use App\Support\BucketContext;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BucketBlacklistRepository
{
    public function find(Blacklist $blacklist, Bucket $bucket): Collection
    {
        BucketContext::set($bucket);

        if ($blacklist->type === 'phone') {
            return BucketContext::db()
                ->table('TELEFONOSCLIENTES')
                ->join('CLIENTES', 'CLIENTES.ID', 'TELEFONOSCLIENTES.CLIENTE')
                ->where('TELEFONOSCLIENTES.TELEFONO', $blacklist->value)
                ->select('CLIENTES.CUENTA', 'CLIENTES.ID', 'CLIENTES.NOMBRE', 'CLIENTES.FECHASIG', 'CLIENTES.ESTATUS')
                ->selectRaw("'{$bucket->id}' AS BUCKET, '{$bucket->name}' AS NOMBREBUCKET")
                ->get();
        }

        return BucketContext::db()
            ->table('CLIENTES')
            ->where('CLIENTES.CUENTA', $blacklist->value)
            ->select('CLIENTES.CUENTA', 'CLIENTES.ID', 'CLIENTES.NOMBRE', 'CLIENTES.FECHASIG', 'CLIENTES.ESTATUS')
            ->selectRaw("'{$bucket->id}' AS BUCKET, '{$bucket->name}' AS NOMBREBUCKET")
            ->get();
    }

    public function delete(Blacklist $blacklist, Bucket $bucket): int
    {
        BucketContext::set($bucket);

        if ($blacklist->type === 'phone') {
            return BucketContext::db()
                ->table('TELEFONOSCLIENTES')
                ->where('TELEFONO', $blacklist->value)
                ->delete();
        }

        return BucketContext::db()
            ->table('CLIENTES')
            ->where('CUENTA', $blacklist->value)
            ->update([
                'ESTATUS' => 'BAJA',
                'FECHARETIRO' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);
    }
}
