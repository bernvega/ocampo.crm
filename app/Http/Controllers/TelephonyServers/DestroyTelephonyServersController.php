<?php

namespace App\Http\Controllers\TelephonyServers;

use App\Http\Controllers\Controller;
use App\Models\TelephonyServer;
use Illuminate\Http\Request;

class DestroyTelephonyServersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id)
    {
        $server = TelephonyServer::find($id);
        $server->delete();

        return response()->json([
            'success' => true,
            'message' => 'Servidor eliminado correctamente.'
        ], 200);
    }
}
