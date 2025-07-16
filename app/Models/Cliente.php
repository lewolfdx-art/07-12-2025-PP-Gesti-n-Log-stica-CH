<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'dni',
        'direccion',
        'telefono',
        'email',
        'estado',
        'lat',
        'lng',
        'documento' // si lo estás usando
    ];

    public function deudas()
    {
        return $this->hasMany(\App\Models\Deuda::class);
    }

    public function pedidos()
    {
        return $this->hasMany(\App\Models\Pedido::class);
    }
}
