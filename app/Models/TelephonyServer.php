<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class TelephonyServer extends Model
{
    protected $table='telephony_servers';
    protected $fillable=['id','name','type','url','api_user','api_password','active'];


    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-m-d H:i:s');
    }

    public function getApiUrlAttribute(): string
    {
        $base = rtrim($this->url, '/');   
        if (!str_starts_with($base, 'http')) {
            $base = 'http://' . $base;
        }
        return "{$base}/vicidial/non_agent_api.php";
    }    
}
