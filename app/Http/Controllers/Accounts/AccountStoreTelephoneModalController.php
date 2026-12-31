<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Rules\ValidateModalTelephoneStore;
use App\Support\BucketContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AccountStoreTelephoneModalController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
    
        $bucket = BucketContext::get();

        $attributes = [
            'telephone' => 'Telefono',
            'belongs' => 'Pertenece',
            'observations' => 'Observaciones',
        ];

        $account = BucketContext::db()
                ->table('CLIENTES')
                ->where('ID',$request->route('id'))
                ->first();

        $validator = Validator::make($request->all(), [
            'telephone' => ['required', new ValidateModalTelephoneStore($account->ID)],
            'belongs' => 'required'
        ], [], $attributes);


        if ($validator->fails()) {
            return response()->json([
                'success' => true,
                'errors' => $validator->getMessageBag()->toArray(),
                'message' => 'Error en los datos del teléfono.'
            ], 200);        
        }

        $consecutive = BucketContext::db()->table('TELEFONOSCLIENTES')->where('CLIENTE',$account->ID)->max('NUMERO') ?? 0;
        $consecutive++;                

        $data = [
            'CLIENTE' => $account->ID,
            'NUMERO' => $consecutive,
            'TELEFONO' => $request->telephone,
            'PERTENECE' => $request->belongs,
            'OBSERVA' => $request->observations == null ? '' : $request->observations,
            'FECHAALTA' => Carbon::now()->format('Y-d-m H:i:s'),
            'WHATSAPP' => 'Desconocido',
        ];

        $className = "App\\Services\\StoreServices\\Telephones\\" . $bucket->folder . "TelephoneBuilder";
        $storeservice = new $className();

        $insertdata = $storeservice->buildData($data,$account);

        $telephone = BucketContext::db()
                ->table('TELEFONOSCLIENTES')
                ->insert($insertdata);

        return response()->json([
            'success' => true,
            'message' => 'El teléfono se guardó correctamente.'
        ], 200);
        
    }
    
}
