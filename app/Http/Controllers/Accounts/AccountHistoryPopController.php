<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Services\ClientSearchSession;
use Illuminate\Http\Request;

class AccountHistoryPopController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($bucket, $client, Request $request, ClientSearchSession $sessionService)
    {
        $sessionService->remove($client, $bucket);
        return response()->json([
            'success' => true
        ], 200);
    }
}
