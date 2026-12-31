<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use App\Support\BucketContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountDemographicsDataController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        //
        $bucket = BucketContext::get();

        $client = BucketContext::db()
                ->table('CLIENTES')
                ->where('ID',$request->route('id'))
                ->first();
        
        $address = BucketContext::db()
                ->table('DOMICILIOS')
                ->where('CLIENTE',$request->route('id'))
                ->first();
        $phones = BucketContext::db()
                ->table('TELEFONOSCLIENTES')
                ->where('CLIENTE',$request->route('id'))
                ->get();
        $emails = BucketContext::db()
                ->table('EMAILS')
                ->where('ClienteID',$request->route('id'))
                ->get();

        $view = view('accounts.partials.demographics',compact('bucket','address', 'phones','emails'))->render();

        return response()->json([
            'success' => true,
            'data' => $view
        ], 200);

    }
}
