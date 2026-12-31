<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserBucketSearchController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $bucket)
    {

        $bucket = Bucket::find($bucket);
        $service = new ConfigDatabaseService($bucket);

        $advisers = DB::connection('bucket_connection')
                    ->table('USUARIOS')
                    ->where('NOMBRE','like','%'.$request->searchtext.'%')
                    ->get();

        $view = view('users.partials.adviser-search',compact('advisers'))->render();

        return response()->json([
            'success' => true,
            'data' => $view
        ], 200);
    }
}
