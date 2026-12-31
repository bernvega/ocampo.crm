<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected $table='COLORES';
    protected $fillable=['ID','DESCRIPCION','COLOR','LETRA','ACTIVA'];
}
