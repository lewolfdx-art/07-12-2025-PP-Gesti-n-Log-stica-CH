<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'volumen_m3',
        'estado',
        'fecha_entrega',
        'direccion_entrega',
        'tipo_concreto', // ✅ Agregado
    ];
    

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

        public function producciones()
    {
        return $this->hasMany(Produccion::class);
    }

}
