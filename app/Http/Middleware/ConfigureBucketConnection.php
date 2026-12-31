<?php

namespace App\Http\Middleware;

use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use App\Support\BucketContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ConfigureBucketConnection
{

    public function handle(Request $request,Closure $next)
    {

        $bucketId = $request->route('bucket');

        if ($bucketId) {
            $bucket = Bucket::findOrFail($request->route('bucket'));
            BucketContext::set($bucket);
        }

        return $next($request);
    }

}
