<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asesor extends Model
{
    protected $table = 'USUARIOS';
    protected $fillable = ['USUARIOID','NOMBRE','INI','PWD','FECHAALTA','FECHAVENCE','SUPERUSER'];
}
