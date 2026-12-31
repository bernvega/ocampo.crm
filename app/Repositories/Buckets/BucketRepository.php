<?php

namespace App\Repositories\Buckets;

use App\Models\Bucket;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class BucketRepository
{
    public function all(): EloquentCollection
    {
        return Bucket::query()
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): ?Bucket
    {
        return Bucket::query()->find($id);
    }

    public function create(array $data): Bucket
    {
        return DB::transaction(fn () => Bucket::create($data));
    }

    public function update(Bucket $bucket, array $data): Bucket
    {
        return DB::transaction(function () use ($bucket, $data) {
            $bucket->update($data);

            return $bucket->refresh();
        });
    }

    public function delete(Bucket $bucket): bool
    {
        return DB::transaction(fn () => (bool) $bucket->delete());
    }

    /**
     * Probar la conexión a una base de datos de bucket usando la
     * configuración base de `config/credentials.php`.
     */
    public function testConnection(string $database): array
    {
        Config::set('database.connections.test_connection', $this->databaseConfig($database));
        DB::purge('test_connection');

        try {
            DB::connection('test_connection')->getPdo();

            return [
                'success' => true,
                'message' => 'La conexión fué exitosa.',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'errors' => 'Could not open connection to the custom database. Error: '.$e->getMessage(),
            ];
        }
    }

    public function listBasic(): Collection
    {
        return Bucket::query()
            ->select('id', 'name', 'description')
            ->orderBy('name')
            ->get();
    }

    public function listWithMetrics(): Collection
    {
        return Bucket::query()
            ->join('bucket_metrics', 'buckets.id', 'bucket_metrics.bucket')
            ->select('buckets.id', 'buckets.name', 'buckets.description', 'bucket_metrics.accounts')
            ->orderBy('buckets.name')
            ->get();
    }

    private function databaseConfig(string $database): array
    {
        return [
            'driver' => config('credentials.driver'),
            'host' => config('credentials.host'),
            'port' => config('credentials.port'),
            'username' => config('credentials.username'),
            'password' => config('credentials.password'),
            'charset' => config('credentials.charset'),
            'collation' => config('credentials.collation'),
            'prefix' => config('credentials.prefix'),
            'strict' => config('credentials.strict'),
            'engine' => config('credentials.engine'),
            'database' => $database,
        ];
    }
}
