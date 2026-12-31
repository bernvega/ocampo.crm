<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Rules\ValidateModalEmailStore;
use App\Support\BucketContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccountStoreEmailModalController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $bucket = BucketContext::get();

        $attributes = [
            'email' => 'Email',
            'name' => 'Nombre',
            'comment' => 'Comentario / Observación',
        ];

        $account = BucketContext::db()
                ->table('CLIENTES')
                ->where('ID',$request->route('id'))
                ->first();

        $validator = Validator::make($request->all(), [
            'email' => ['required', new ValidateModalEmailStore($account->ID)],
        ], [], $attributes);


        if ($validator->fails()) {
            return response()->json([
                'success' => true,
                'errors' => $validator->getMessageBag()->toArray(),
                'message' => 'Error en los datos del email.'
            ], 200);        
        }

        $consecutive = BucketContext::db()->table('EMAILS')->where('ClienteID',$account->ID)->max('Numero') ?? 0;
        $consecutive++;                

        $data = [
            'ClienteID' => $account->ID,
            'Numero' => $consecutive,
            'Email' => $request->email,
            'Nombre' => $request->name == null ? '' : $request->name,
            'Comentario' => $request->comment == null ? '' : $request->comment,
            'EntryDt' => Carbon::now()->format('Y-d-m H:i:s'),
            'Verificado' => false,
            'Estatus' => '',
        ];

        $email = BucketContext::db()
                ->table('EMAILS')
                ->insert($data);

        return response()->json([
            'success' => true,
            'message' => 'El email se guardó correctamente.'
        ], 200);


    }
}
