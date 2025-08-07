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
        
        // ✅ Faltaban estos
        'metros_cubicos',
        'precio_m3',
        'monto_deuda',
        'tipo_concreto',
        'estado_deuda',
        'observaciones_deuda',
    ];



    public function pedidos()
    {
        return $this->hasMany(\App\Models\Pedido::class);
    }
}
