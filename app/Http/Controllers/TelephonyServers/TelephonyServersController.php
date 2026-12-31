<?php

namespace App\Http\Controllers\TelephonyServers;

use App\Http\Controllers\Controller;
use App\Models\TelephonyServer;
use Illuminate\Http\Request;

class TelephonyServersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $servers=TelephonyServer::all();
        return view('telephony_servers/index',compact('servers'));
    }
}
