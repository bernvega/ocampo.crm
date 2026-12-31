<?php

namespace App\Http\Controllers\Blacklists;

use App\Http\Controllers\Controller;
use App\Services\Blacklists\BlacklistService;

class BlacklistsPbxDeleteController extends Controller
{
    public function __invoke(int $blacklist, BlacklistService $service)
    {
        $record = $service->find($blacklist);
        abort_if($record === null, 404);

        return response()->json($service->deleteInPbx($record));
    }
}
