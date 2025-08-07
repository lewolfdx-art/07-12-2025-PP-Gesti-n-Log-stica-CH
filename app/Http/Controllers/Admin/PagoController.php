<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\Cliente;
use App\Models\HistorialAbono;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = Pago::with('cliente')->latest()->get();
        return view('admin.pagos.index', compact('pagos'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        return view('admin.pagos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'abono'      => 'required|numeric|min:0',
            'fecha'      => 'required|date',
            'metodo'     => 'required|string',
            'estado'     => 'required|string',
        ]);

        $cliente = Cliente::findOrFail($request->cliente_id);
        $montoTotal = $cliente->monto_deuda ?? 0;

        // ✅ Creamos el pago principal
        $pago = Pago::create([
            'cliente_id'  => $cliente->id,
            'monto_total' => $montoTotal,
            'abono'       => 0, // abono se manejará con el historial
            'saldo_deuda' => $montoTotal,
            'fecha'       => $request->fecha,
            'metodo'      => $request->metodo,
            'estado'      => 'pendiente',
        ]);

        // ✅ Guardamos el primer abono en el historial
        HistorialAbono::create([
            'pago_id' => $pago->id,
            'monto'   => $request->abono,
            'fecha'   => $request->fecha,
        ]);

        // ✅ Recalculamos saldo
        $total_abonado = $pago->historial_abonos()->sum('monto');
        $saldo = $montoTotal - $total_abonado;

        $pago->update([
            'abono'       => $total_abonado,
            'saldo_deuda' => $saldo,
            'estado'      => ($saldo <= 0) ? 'completado' : 'pendiente',
        ]);

        return redirect()->route('admin.pagos.index')
                         ->with('success', '✅ Pago registrado y primer abono agregado.');
    }

    public function show(Pago $pago)
    {
        return view('admin.pagos.show', compact('pago'));
    }

    public function edit(Pago $pago)
    {
        $clientes = Cliente::all();
        return view('admin.pagos.edit', compact('pago', 'clientes'));
    }

    public function update(Request $request, Pago $pago)
    {
        $request->validate([
            'abono'      => 'required|numeric|min:0',
            'fecha'      => 'required|date',
            'metodo'     => 'required|string',
            'estado'     => 'nullable|string',
        ]);

        // ✅ Guardar un nuevo abono en historial (NO reemplaza el anterior)
        HistorialAbono::create([
            'pago_id' => $pago->id,
            'monto'   => $request->abono,
            'fecha'   => $request->fecha,
        ]);

        // ✅ Sumar todos los abonos
        $total_abonado = $pago->historial_abonos()->sum('monto');

        // ✅ Recalcular saldo
        $saldo = $pago->monto_total - $total_abonado;
        if ($saldo < 0) $saldo = 0;

        // ✅ Actualizar pago principal
        $pago->update([
            'abono'       => $total_abonado,
            'saldo_deuda' => $saldo,
            'metodo'      => $request->metodo,
            'estado'      => ($saldo <= 0) ? 'completado' : 'pendiente',
        ]);

        return redirect()->route('admin.pagos.index')
                         ->with('success', '✅ Nuevo abono registrado y saldo recalculado.');
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();
        return redirect()->route('admin.pagos.index')
                         ->with('success', '✅ Pago eliminado.');
    }
}
