<?php

namespace App\Http\Controllers\TelephonyServers;

use App\Http\Controllers\Controller;
use App\Models\TelephonyServer;
use Illuminate\Http\Request;

class ModifyTelephonyServersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request,$id)
    {
        $server = TelephonyServer::find($id);
        return view('telephony_servers.edit', compact('server'));
    }
}
