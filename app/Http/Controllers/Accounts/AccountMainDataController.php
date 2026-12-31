<?php

namespace App\Http\Controllers\Accounts;

use App\DTOs\ClientSearchResultDTO;
use App\Entities\AccountSession;
use App\Http\Controllers\Controller;
use App\Models\Bucket;
use App\Services\ClientSearchSession;
use App\Services\ConfigDatabaseService;
use App\Support\BucketContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountMainDataController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request,ClientSearchSession $sessionService)
    {
        $bucket = BucketContext::get();
        $client = BucketContext::db()
                ->table('CLIENTES')
                ->where('ID',$request->route('id'))
                ->first();
        
        $dto = new ClientSearchResultDTO(
            clientId: $client->ID,
            clientName: $client->NOMBRE,
            bucketId: $bucket->id,
            bucketName: $bucket->name,
            folder:$bucket->folder,
            color:$bucket->color,
        );
        $sessionService->add($dto);

        return view('accounts/account-file',compact('bucket'))->with(['client' => $request->route('id'),'clientname' => $client->NOMBRE]);
    }
}
