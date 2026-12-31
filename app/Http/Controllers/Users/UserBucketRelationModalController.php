<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserBucketRelationModalController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $bucket, $user)
    {
        $bucket = Bucket::find($bucket);        
        return view('users.modals.user-bucket-relation', compact('bucket') )->render();
    }
}
