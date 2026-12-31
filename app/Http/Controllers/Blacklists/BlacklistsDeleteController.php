<?php

namespace App\Http\Controllers\Blacklists;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blacklists\BlacklistBucketActionRequest;
use App\Services\Blacklists\BlacklistService;
use App\Support\BucketContext;

class BlacklistsDeleteController extends Controller
{
    public function __invoke(BlacklistBucketActionRequest $request, BlacklistService $service)
    {
        $blacklist = $service->find($request->validated('blacklist_id'));
        abort_if($blacklist === null, 404);

        $bucket = BucketContext::get();
        abort_if($bucket === null, 404);

        $deletedRows = $service->deleteFromBucket($blacklist, $bucket);

        return response()->json([
            'success' => true,
            'message' => 'El registro se eliminó correctamente.',
            'empty' => $deletedRows <= 0,
            'data' => [
                'rows' => $deletedRows,
            ],
            'status' => 'OK',
        ], 200);
    }
}
