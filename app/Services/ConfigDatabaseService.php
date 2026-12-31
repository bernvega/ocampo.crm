<?php

namespace App\Services;

use App\Models\Bucket;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class ConfigDatabaseService
{

    public function __construct(Bucket $bucket) {
        $this->setCurrentDatabase($bucket);
    }

    public function setCurrentDatabase(Bucket $bucket)
    {

        $customConfig = [
            'driver'    => config('credentials.driver'),
            'host'      => config('credentials.host'),
            'port'      => config('credentials.port'),
            'username'  => config('credentials.username'),
            'password'  => config('credentials.password'),
            'charset'   => config('credentials.charset'),
            'collation' => config('credentials.collation'),
            'prefix'    => config('credentials.prefix'),
            'strict'    => config('credentials.strict'),
            'engine'    => config('credentials.engine'),
            'database'  => $bucket->database,
        ];
        Config::set('database.connections.bucket_connection', $customConfig);
        DB::purge('bucket_connection');
    }

}