<?php

namespace App\Http\Controllers\TelephonyServers;

use App\Http\Controllers\Controller;
use App\Models\TelephonyServer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateTelephonyServersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id)
    {
        $server = TelephonyServer::find($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'type' => 'required',
            'url' => 'required',
            'api_user' => 'required',
            'api_password' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect('telephony-servers/'.$server->id.'/edit')
                        ->withErrors($validator)
                        ->withInput();
        }

        $server->name = $request->name;
        $server->type = $request->type;
        $server->url = $request->url;
        $server->api_user = $request->api_user;
        $server->api_password = $request->api_password;
        $server->updated_at = Carbon::now()->format('Y-d-m H:i:s');
        $server->save();

        return redirect('telephony-servers');        
    }
}
