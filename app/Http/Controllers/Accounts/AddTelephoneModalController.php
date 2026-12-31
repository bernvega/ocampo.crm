<?php

namespace App\Http\Controllers\Accounts;

use App\Http\Controllers\Controller;
use App\Support\BucketContext;
use Illuminate\Http\Request;

class AddTelephoneModalController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $bucket = BucketContext::get();

        return view('accounts.modals.add-telephone')->render();

    }
    
}
