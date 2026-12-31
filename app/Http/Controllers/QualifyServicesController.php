<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use GuzzleHttp\Client;

class QualifyServicesController extends Controller
{
    public function index() {
        return view('qualify.index');
    }

    public function qualify() {
        $url = env('API_QUALIFYSERVICES_BASEURL');
        $client = new Client();

        $phones = DB::table('qualify_phones')
                ->whereNull('qualify')
                ->select('client', 'phone_number','phone')
                ->get();

        $phones_qualify = DB::table('qualify_phones')
                ->whereNull('qualify')
                ->limit(1000)
                ->pluck('phone')
                ->toArray();

        $client = new Client();
            $headers = [
            'Authorization' => 'cUJWUkZWN1VmUWxHY0VWTWRFV1c=',
            'Content-Type' => 'application/json'
            ];
        $res = $client->post($url, [
                        'headers' => [
                        'Authorization' => 'cUJWUkZWN1VmUWxHY0VWTWRFV1c=',
                        'Content-Type'  => 'application/json',
                        
                    ],
                    'json' => [ 
                        'numbers' => $phones_qualify
                    ]
                ]);
        dd($res->getBody()->getContents());

    }

}
