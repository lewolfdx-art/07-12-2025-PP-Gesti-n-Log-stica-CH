<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialAbono extends Model
{
    use HasFactory;

    protected $fillable = [
        'pago_id',
        'monto',
        'fecha',
    ];

    public function pago()
    {
        return $this->belongsTo(Pago::class);
    }
}
