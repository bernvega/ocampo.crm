<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use App\Support\BucketContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountCommentsDataController extends Controller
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
        
        $comments = BucketContext::db()
                ->table('GESTIONTELEFONICA')
                ->leftJoin('CLIENTECOLOR', function ($join) {
                    $join->on('CLIENTECOLOR.CLIENTE', 'GESTIONTELEFONICA.CLIENTE')
                    ->on('CLIENTECOLOR.GESTION', 'GESTIONTELEFONICA.NUMERO');
                })
                ->join('USUARIOS', 'USUARIOS.USUARIOID','GESTIONTELEFONICA.GESTOR')
                ->where('GESTIONTELEFONICA.CLIENTE',$request->route('id'))
                ->select('GESTIONTELEFONICA.*', 'USUARIOS.NOMBRE AS ASESOR', 'USUARIOS.INI AS INICIALES', 'CLIENTECOLOR.COLOR')
                ->orderByDesc('GESTIONTELEFONICA.FECHAGESTION')
                ->get();
        $view = view('accounts.partials.comments',compact('comments'))->render();

        return response()->json([
            'success' => true,
            'data' => $view
        ], 200);
    }
}
