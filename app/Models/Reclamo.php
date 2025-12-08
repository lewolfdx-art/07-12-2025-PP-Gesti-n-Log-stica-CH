<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamo extends Model
{
    protected $fillable = [
        'nombre',
        'dni',
        'domicilio',
        'telefono',
        'email',
        'tipo_bien',
        'tipo_reclamo',
        'mensaje',
        'firma',
        'ip'
    ];

    protected $table = 'reclamos';
}