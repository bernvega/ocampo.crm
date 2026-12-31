<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use App\Support\BucketContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountAgreementsDataController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $bucket = BucketContext::get();

        $client = BucketContext::db()
                ->table('CLIENTES')
                ->where('ID',$request->route('id'))
                ->first();        
        $agreement = BucketContext::db()
                ->table('CONVENIOS')
                ->join('USUARIOS', 'USUARIOS.USUARIOID','CONVENIOS.GESTOR')
                ->where('CLIENTE',$request->route('id'))
                ->select('CONVENIOS.*', 'USUARIOS.NOMBRE AS ASESOR')
                ->orderByDesc('CONVENIOS.NUMERO')
                ->first();
        if($agreement) {
            $details = BucketContext::db()
                    ->table('DETALLECONVENIOS')
                    ->join('CONVENIOS', function ($join) {
                        $join->on('CONVENIOS.CLIENTE','DETALLECONVENIOS.CLIENTE')
                        ->on('CONVENIOS.NUMERO','DETALLECONVENIOS.NUMERO');
                    })
                    ->where('CONVENIOS.CLIENTE',$request->route('id'))
                    ->where('DETALLECONVENIOS.NUMERO',$agreement->NUMERO)
                    ->select('DETALLECONVENIOS.*')
                    ->get();
        } else {
            $details = null;
        }

        $view = view('accounts.partials.agreements',compact('agreement','details'))->render();

        return response()->json([
            'success' => true,
            'data' => $view
        ], 200);
        
    }
}
