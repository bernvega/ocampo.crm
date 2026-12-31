<?php

namespace App\Support;

use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use Illuminate\Support\Facades\DB;

class BucketContext
{

    protected static ?Bucket $bucket = null;

    public static function set(Bucket $bucket): void
    {
        self::$bucket=$bucket;

        app(ConfigDatabaseService::class)->setCurrentDatabase($bucket);
    }

    public static function get(): ?Bucket
    {
        return self::$bucket;
    }

    public static function connection(): string
    {
        return 'bucket_connection';
    }

    public static function clear(): void
    {
        self::$bucket = null;
    }

    public static function db()
    {

        return DB::connection('bucket_connection');

    }


}
