<?php

namespace App\Http\Controllers\Blacklists;

use App\Http\Controllers\Controller;
use App\Services\Blacklists\BlacklistService;

class BlacklistsPbxFinderController extends Controller
{
    public function __invoke(int $blacklist, BlacklistService $service)
    {
        $record = $service->find($blacklist);
        abort_if($record === null, 404);

        $results = $service->searchInPbx($record);
        $clusterReport = $results['leads'] ?? [];
        $viewresults = view('blacklists.pbxresults', compact('clusterReport'))->render();

        return response()->json([
            'message' => 'Proceso de búsqueda finalizado.',
            'empty' => count($clusterReport) <= 0,
            'data' => $viewresults,
        ]);
    }
}
