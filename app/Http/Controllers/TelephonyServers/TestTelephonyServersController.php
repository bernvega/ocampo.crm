<?php

namespace App\Http\Controllers\TelephonyServers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TestTelephonyServersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {

            $url = rtrim($request->base_url, '/').'/vicidial/non_agent_api.php?function=version';

            $response = Http::timeout(10)->get($url);

            return response()->json([
                'success' => true,
                'body' => $response->body()
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'errors' => "Could not open connection to the custom database. Error: ".$e->getMessage()
            ], 200);
        }
    }
}
