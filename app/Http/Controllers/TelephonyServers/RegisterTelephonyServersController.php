<?php

namespace App\Http\Controllers\TelephonyServers;

use App\Http\Controllers\Controller;
use App\Models\TelephonyServer;
use Illuminate\Http\Request;

class RegisterTelephonyServersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $server = new TelephonyServer();
        return view('telephony_servers.create',compact('server'));
    }
}
