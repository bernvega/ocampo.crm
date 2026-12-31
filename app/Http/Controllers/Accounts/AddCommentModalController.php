<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Models\ActionCode;
use App\Models\Bucket;
use App\Services\ConfigDatabaseService;
use App\Support\BucketContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddCommentModalController extends Controller
{
    public function __invoke(Request $request, $id)
    {
        $bucket = BucketContext::get();

        $actioncodes = BucketContext::db()
                ->table('CODIGOSACCION')
                ->get();
        $colors = BucketContext::db()
                ->table('COLORES')
                ->get();

        return view('accounts.modals.add-comment',compact('actioncodes','colors'))->render();
    }
}
