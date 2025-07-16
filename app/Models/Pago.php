<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Deuda;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'deuda_id',
        'concepto',
        'monto_total',
        'abono',
        'saldo_deuda',   // Cambiado de 'deuda'
        'fecha',
        'metodo',
        'estado',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function deuda()
    {
        return $this->belongsTo(Deuda::class);
    }

    // Actualiza el estado de la deuda automáticamente cuando se guarda un pago
    protected static function booted()
    {
        static::saved(function ($pago) {
            if ($pago->deuda_id) {
                // Cargar la deuda desde la base de datos para asegurarnos que es un objeto
                $deuda = Deuda::find($pago->deuda_id);
    
                if ($deuda) {
                    $totalAbonado = $deuda->pagos()->sum('abono');
                    $montoDeuda   = $deuda->monto;
    
                    if ($totalAbonado >= $montoDeuda) {
                        $deuda->estado = 'pagado';
                    } elseif ($totalAbonado > 0) {
                        $deuda->estado = 'abonado';
                    } else {
                        $deuda->estado = 'pendiente';
                    }
    
                    $deuda->saveQuietly();
                }
            }
        });
    }
    
}
