<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class DeudaMasivaController extends Controller
{
    public function index()
    {
        $clientesDeudores = Cliente::with('deudas')
            ->whereHas('deudas', function ($query) {
                $query->where('estado', 'pendiente')
                      ->orWhere('estado', 'abonado');
            })
            ->get()
            ->map(function ($cliente) {
                $deudaTotal = $cliente->deudas->sum('monto');
                $ultimoPago = $cliente->deudas->sortByDesc('fecha')->first()?->fecha;

                return (object)[
                    'id'           => $cliente->id, // 👈 agregado
                    'nombre'       => $cliente->nombre,
                    'documento'    => $cliente->documento,
                    'deuda'        => $deudaTotal,
                    'ultimo_pago'  => $ultimoPago,
                    'estado'       => $deudaTotal > 0 ? 'Con Deuda' : 'Al Día',
                ];
            });

        return view('deuda-masiva.index', compact('clientesDeudores'));
    }
}
