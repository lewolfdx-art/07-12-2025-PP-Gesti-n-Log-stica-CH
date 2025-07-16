<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produccion extends Model
{
    use HasFactory;

    // Campos que pueden ser asignados masivamente
    protected $fillable = [
        'pedido_id',
        'fecha',
        'volumen_m3',
        'observaciones',
    ];

    // Relación opcional con Pedido
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
}
