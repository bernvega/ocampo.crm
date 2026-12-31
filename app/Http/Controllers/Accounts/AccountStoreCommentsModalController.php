<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Models\Asesor;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use App\Support\BucketContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AccountStoreCommentsModalController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $bucket = BucketContext::get();

        $attributes = [
            'ca' => 'Código de Acción',
            'cr' => 'Código de Resultado',
            'comment' => 'Gestión',
        ];

        $validator = Validator::make($request->all(), [
            'ca' => 'required',
            'cr' => 'required',
            'comment' => 'required',
        ], [], $attributes);

        if ($validator->fails()) {
            return response()->json([
                'success' => true,
                'errors' => $validator->getMessageBag()->toArray(),
                'message' => 'Error en los datos del comentario.'
            ], 200);        
        }

        $asesor = BucketContext::db()
                ->table('USUARIOS')
                ->where('SUPERUSER',Auth::user()->ID)
                ->first();

        $account = BucketContext::db()
                ->table('CLIENTES')
                ->where('ID',$request->route('id'))
                ->first();

        $consecutive = BucketContext::db()->table('GESTIONTELEFONICA')->where('CLIENTE',$account->ID)->max('NUMERO') ?? 0;
        $consecutive++;                

        $data = [
            'CLIENTE' => $account->ID,
            'NUMERO' => $consecutive,
            'FECHAGESTION' => Carbon::now()->format('Y-d-m H:i:s'),
            'FECHACAPTURA' => Carbon::now()->format('Y-d-m H:i:s'),
            'CA' => $request->ca,
            'CR' => $request->cr,
            'GESTION' => $request->comment,
            'GESTOR' => $asesor->USUARIOID,
            'ES' => 'SALIENTE',
            'DICTAMEN' => $account->DICTAMENGESTION,
            'ORIGEN' => 2,
            'TIEMPO' => 0,
            'RESALTAR' => $request->color == null ? 0 : 1
        ];

        $className = "App\\Services\\StoreServices\\Comments\\" . $bucket->folder . "CommentBuilder";
        $storeservice = new $className();

        $insertdata = $storeservice->buildData($data,$account);

        $comment = BucketContext::db()
                ->table('GESTIONTELEFONICA')
                ->insert($insertdata);

        if($request->input('color')) {
            BucketContext::db()
                ->table('CLIENTECOLOR')
                ->insert([
                    'CLIENTE' => $account->ID,
                    'GESTION' => $consecutive,
                    'COLOR' => $request->color
                ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'La gestión se guardó correctamente.'
        ], 200);
        
    }
}
