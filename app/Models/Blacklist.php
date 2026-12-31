<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model
{
    protected $table = 'Blacklists';
    protected $fillable=['type','value','comments','created_by'];
    protected $dateFormat = 'Y-m-d H:i:s';


    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Ymd H:i:s');
    }    

}
