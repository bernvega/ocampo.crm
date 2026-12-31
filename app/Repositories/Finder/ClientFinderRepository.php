<?php

namespace App\Repositories\Finder;

use App\Models\Bucket;
use App\Support\BucketContext;
use Illuminate\Support\Collection;

class ClientFinderRepository
{
    public function findInBucket(Bucket $bucket, array $criteria): Collection
    {
        BucketContext::set($bucket);

        return BucketContext::db()
            ->table('CLIENTES')
            ->when(! empty($criteria['email']), function ($query) {
                return $query->leftJoin('EMAILS', 'CLIENTES.ID', '=', 'EMAILS.ClienteID');
            })
            ->when(! empty($criteria['phone']), function ($query) {
                return $query->join('TELEFONOSCLIENTES', 'TELEFONOSCLIENTES.CLIENTE', 'CLIENTES.ID');
            })
            ->when(! empty($criteria['name']), function ($query) use ($criteria) {
                $parts = preg_split('/\s+/', trim($criteria['name']));

                $query->where(function ($query) use ($parts) {
                    foreach ($parts as $part) {
                        $query->where('CLIENTES.NOMBRE', 'like', "%{$part}%");
                    }
                });
            })
            ->when(! empty($criteria['email']), function ($query) use ($criteria) {
                return $query->where('EMAILS.Email', 'like', "%{$criteria['email']}%");
            })
            ->when(! empty($criteria['includeinactive']), function ($query) {
                return $query->where('CLIENTES.ESTATUS', '!=', 'BAJA');
            })
            ->when(! empty($criteria['phone']), function ($query) use ($criteria) {
                return $query->where('TELEFONOSCLIENTES.TELEFONO', 'like', "%{$criteria['phone']}%");
            })
            ->select('CLIENTES.ID', 'CLIENTES.NOMBRE', 'CLIENTES.FECHASIG', 'CLIENTES.ESTATUS')
            ->selectRaw('? AS BUCKET, ? AS NOMBREBUCKET', [$bucket->id, $bucket->name])
            ->distinct()
            ->get();
    }
}
