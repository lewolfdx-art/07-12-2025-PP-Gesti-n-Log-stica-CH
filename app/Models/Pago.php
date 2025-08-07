<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'monto_total',
        'abono',
        'saldo_deuda',
        'fecha',
        'metodo',
        'estado',
    ];

    /**
     * Relación: un pago pertenece a un cliente
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Relación: un pago tiene muchos abonos en el historial
     */
    public function historial_abonos()
    {
        return $this->hasMany(HistorialAbono::class);
    }
}
