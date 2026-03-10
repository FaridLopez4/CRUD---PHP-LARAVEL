<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expediente extends Model
{
    protected $fillable = [
        'numero_expediente',
        'descripcion',
        'estado',
        'fecha_apertura'
    ];
}