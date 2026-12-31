<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use App\Support\BucketContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountPaymentsDataController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $bucket = BucketContext::get();
        
        $payments = BucketContext::db()
                ->table('PAGOS')
                ->where('CLIENTE',$request->route('id'))
                ->get();
        
        $client = BucketContext::db()
                ->table('CLIENTES')
                ->where('ID',$request->route('id'))
                ->first();

        $view = view('accounts.partials.payments',compact('client','payments'))->render();

        return response()->json([
            'success' => true,
            'data' => $view
        ], 200);
    }
}
