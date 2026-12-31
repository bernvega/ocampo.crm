<?php

namespace App\Http\Controllers\Blacklists;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blacklists\BlacklistBucketActionRequest;
use App\Services\Blacklists\BlacklistService;
use App\Support\BucketContext;

class BlacklistsFinderController extends Controller
{
    public function __invoke(BlacklistBucketActionRequest $request, BlacklistService $service)
    {
        $blacklist = $service->find($request->validated('blacklist_id'));
        abort_if($blacklist === null, 404);

        $bucket = BucketContext::get();
        abort_if($bucket === null, 404);

        $results = $service->findInBucket($blacklist, $bucket);
        $values = view('blacklists.results', compact('results'))->render();

        return response()->json([
            'success' => true,
            'message' => 'Clientes obtenidos correctamente.',
            'status' => 'OK',
            'empty' => $results->isEmpty(),
            'data' => $values,
        ], 200);
    }
}
