<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\Cliente;
use App\Models\Deuda;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = Pago::with(['cliente', 'deuda'])->latest()->get();
        return view('admin.pagos.index', compact('pagos'));
    }

    public function create()
    {
        $clientes = Cliente::all();

        $deudas = Deuda::with('cliente')
            ->where('estado', '!=', 'pagado')
            ->orderBy('fecha', 'desc')
            ->get();

        return view('admin.pagos.create', compact('clientes', 'deudas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id'   => 'required|exists:clientes,id',
            'deuda_id'     => 'nullable|exists:deudas,id',
            'monto_total'  => 'required|numeric|min:0.01',
            'abono'        => 'required|numeric|min:0',
            'fecha'        => 'required|date',
            'metodo'       => 'nullable|string|max:100',
            'estado'       => 'required|in:completado,pendiente',
        ]);

        $deudaCalculada = $request->monto_total - $request->abono;

        // Si no hay deuda seleccionada, buscar o crear una
        if (!$request->filled('deuda_id')) {
            $deudaExistente = Deuda::where('cliente_id', $request->cliente_id)
                ->where('estado', '!=', 'pagado')
                ->first();

            if (!$deudaExistente) {
                $nuevaDeuda = Deuda::create([
                    'cliente_id'    => $request->cliente_id,
                    'monto'         => $deudaCalculada,
                    'fecha'         => $request->fecha,
                    'estado'        => 'abonado',
                    'observaciones' => 'Deuda generada por pago parcial',
                ]);
                $request->merge(['deuda_id' => $nuevaDeuda->id]);
            } else {
                $request->merge(['deuda_id' => $deudaExistente->id]);
            }
        }

        // Crear el pago con campos nuevos
        $pago = Pago::create([
            'cliente_id'   => $request->cliente_id,
            'deuda_id'     => $request->deuda_id,
            'concepto'     => $request->concepto,
            'monto_total'  => $request->monto_total,
            'abono'        => $request->abono,
            'saldo_deuda'  => $request->monto_total - $request->abono,
            'fecha'        => $request->fecha,
            'metodo'       => $request->metodo,
            'estado'       => 'completado',
        ]);
        

        if ($pago->deuda_id) {
            $deuda = Deuda::find($pago->deuda_id);
            if ($deuda) {
                $this->actualizarEstadoDeuda($deuda);
        
                return redirect()
                    ->route('admin.deudas.show', $deuda->id)
                    ->with('success', 'Pago registrado correctamente.');
            }
        }
        return redirect()->route('admin.pagos.index')->with('success', 'Pago registrado correctamente.');
    }

    public function show(Pago $pago)
    {
        return view('admin.pagos.show', compact('pago'));
    }

    public function edit(Pago $pago)
    {
        $clientes = Cliente::all();

        $deudas = Deuda::with('cliente')
            ->where('estado', '!=', 'pagado')
            ->orWhere('id', $pago->deuda_id)
            ->get();

        return view('admin.pagos.edit', compact('pago', 'clientes', 'deudas'));
    }

    public function update(Request $request, Pago $pago)
    {
        $request->validate([
            'cliente_id'   => 'required|exists:clientes,id',
            'deuda_id'     => 'nullable|exists:deudas,id',
            'monto_total'  => 'required|numeric|min:0.01',
            'abono'        => 'required|numeric|min:0',
            'fecha'        => 'required|date',
            'metodo'       => 'required|string|max:100',
            'estado'       => 'required|in:completado,pendiente',
        ]);
    
        $deudaCalculada = $request->monto_total - $request->abono;
    
        $pago->update([
            'cliente_id'   => $request->cliente_id,
            'deuda_id'     => $request->deuda_id,
            'concepto'     => $request->concepto,
            'monto_total'  => $request->monto_total,
            'abono'        => $request->abono,
            'saldo_deuda'  => $deudaCalculada,
            'fecha'        => $request->fecha,
            'metodo'       => $request->metodo,
            'estado'       => $request->estado,
        ]);
    
        if ($pago->deuda_id) {
            $deuda = Deuda::find($pago->deuda_id);
            if ($deuda) {
                $this->actualizarEstadoDeuda($deuda);
            }
        }
    
        return redirect()->route('admin.pagos.index')->with('success', 'Pago actualizado correctamente.');
    }
    
    public function destroy(Pago $pago)
    {
        $deuda = $pago->deuda;
        $pago->delete();

        if ($deuda) {
            $this->actualizarEstadoDeuda($deuda);
        }

        return redirect()->route('admin.pagos.index')->with('success', 'Pago eliminado correctamente.');
    }

    private function actualizarEstadoDeuda(Deuda $deuda)
    {
        $totalAbonado = $deuda->pagos()->sum('abono');

        if ($totalAbonado == 0) {
            $deuda->estado = 'pendiente';
        } elseif ($totalAbonado >= $deuda->monto) {
            $deuda->estado = 'pagado';
        } else {
            $deuda->estado = 'abonado';
        }

        $deuda->save();
    }
}
