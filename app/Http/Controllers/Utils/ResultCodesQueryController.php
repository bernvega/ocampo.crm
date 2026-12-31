<?php

namespace App\Http\Controllers\Utils;

use App\Http\Controllers\Controller;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultCodesQueryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($bckt, $ca, Request $request, ConfigDatabaseService $service)
    {
        $bucket = Bucket::find($bckt);
        $service->setCurrentDatabase($bucket);

        $resultcodes = DB::connection('bucket_connection')
                ->table('CODIGOSRESULTADO')
                ->where('CA',$ca)
                ->get();
        $view = view('utils.lists.result-codes',compact('resultcodes'))->render(); 
        return response()->json([
            'success' => true,
            'message' => 'Servidor eliminado correctamente.',
            'data' => $view
        ], 200);

    }
}
