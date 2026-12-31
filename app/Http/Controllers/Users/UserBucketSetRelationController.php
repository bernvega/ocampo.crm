<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Bucket;
use App\Models\User;
use App\Models\UserBucketAssignment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserBucketSetRelationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $bucket, $user)
    {
        $bucket = Bucket::find($bucket);
        $user = User::find($user);

        UserBucketAssignment::insert(
        [
            'user_id' => $user->id,
            'bucket_id' => $bucket->id,
            'bucket_user_id' => $request->userid,
            'active' => true,
            'created_at' => Carbon::now()->format('Y-d-m H:i:s'),
            'updated_at' => Carbon::now()->format('Y-d-m H:i:s')

        ]);

        return response()->json([
            'success' => true,
            'data' => 'El bucket se relacionó correctamente'
        ], 200);

    }
}
