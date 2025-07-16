<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cliente;
use App\Models\Pago;

class Deuda extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'monto',
        'fecha',
        'estado',
        'observaciones',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    // ✅ Corrige para usar el nuevo campo "abono"
    public function getMontoAbonadoAttribute()
    {
        return $this->pagos()->where('estado', 'completado')->sum('abono');
    }

    public function getMontoRestanteAttribute()
    {
        $restante = $this->monto - $this->monto_abonado;
        return $restante < 0 ? 0 : $restante;
    }

    public function getExcedentePagadoAttribute()
    {
        $excedente = $this->monto_abonado - $this->monto;
        return $excedente > 0 ? $excedente : 0;
    }
}
