<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\Cliente;
use App\Models\HistorialAbono;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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
        // ✅ Validaciones
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'abono'      => 'required|numeric|min:0',
            'fecha'      => 'required|date',
            'metodo'     => 'required|string',
            'estado'     => 'required|string',
        ]);

        // ✅ Obtener cliente y su deuda
        $cliente = Cliente::findOrFail($request->cliente_id);
        $montoTotal = $cliente->monto_deuda ?? 0;

        // ✅ Crear pago inicial
        $pago = Pago::create([
            'cliente_id'  => $cliente->id,
            'monto_total' => $montoTotal,
            'abono'       => 0,
            'saldo_deuda' => $montoTotal,
            'fecha'       => $request->fecha,
            'metodo'      => $request->metodo,
            'estado'      => 'pendiente',
        ]);

        // ✅ Registrar primer abono en historial
        HistorialAbono::create([
            'pago_id' => $pago->id,
            'monto'   => $request->abono,
            'fecha'   => $request->fecha,
        ]);

        // ✅ Recalcular saldo y estado
        $total_abonado = $pago->historial_abonos()->sum('monto');
        $saldo = $montoTotal - $total_abonado;

        $pago->update([
            'abono'       => $total_abonado,
            'saldo_deuda' => $saldo,
            'estado'      => ($saldo <= 0) ? 'completado' : 'pendiente',
        ]);

        // ✅ Generar correlativo y número de comprobante
        $lastPago = Pago::where('serie', 'B001')->latest('id')->first();
        $nextCorrelativo = $lastPago ? $lastPago->correlativo + 1 : 1;

        $pago->update([
            'serie'             => 'B001', // podrías hacerlo dinámico
            'correlativo'       => $nextCorrelativo,
            'numero_comprobante'=> 'B001-' . str_pad($nextCorrelativo, 6, '0', STR_PAD_LEFT),
            'tipo_comprobante'  => 'boleta',
        ]);

        return redirect()->route('admin.pagos.show', $pago)
                         ->with('success', '✅ Pago registrado con boleta y primer abono agregado.');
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

        // ✅ Nuevo abono en historial
        HistorialAbono::create([
            'pago_id' => $pago->id,
            'monto'   => $request->abono,
            'fecha'   => $request->fecha,
        ]);

        // ✅ Calcular total abonado y saldo
        $total_abonado = $pago->historial_abonos()->sum('monto');
        $saldo = max(0, $pago->monto_total - $total_abonado);

        // ✅ Actualizar pago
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

    public function boleta(Pago $pago)
    {
        
        $pdf = Pdf::loadView('admin.pagos.boleta', compact('pago'))
                  ->setPaper([0, 0, 240, 600]);
    
        return $pdf->stream('boleta_'.$pago->id.'.pdf');
    }

    // ✅ NUEVO MÉTODO PARA MOSTRAR BOLETA CON QR
    public function showBoleta($id)
    {
        $pago = Pago::findOrFail($id);

        // Datos para el QR
        $qrData = "Comprobante: {$pago->numero_comprobante} | ".
                  "Monto: S/ {$pago->monto_total} | ".
                  "Fecha: {$pago->created_at->format('d/m/Y')}";

        return view('admin.pagos.boleta', compact('pago', 'qrData'));
    }
}
