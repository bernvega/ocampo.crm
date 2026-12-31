<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionCode extends Model
{
    protected $table="CODIGOSACCION";
    protected $fillable = ['CLAVE','DESCRIBE'];
    
}
