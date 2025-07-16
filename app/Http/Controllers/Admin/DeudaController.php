<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deuda;
use App\Models\Cliente;
use Illuminate\Http\Request;

class DeudaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('cliente')) {
            $clienteId = $request->input('cliente');
            $deudas = Deuda::where('cliente_id', $clienteId)->with('cliente')->get();
            $cliente = Cliente::find($clienteId);
        } else {
            $deudas = Deuda::with('cliente')->get();
            $cliente = null;
        }

        return view('admin.deudas.index', compact('deudas', 'cliente'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        return view('admin.deudas.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'monto' => 'required|numeric',
            'fecha' => 'required|date',
            'estado' => 'required|in:pendiente,abonado,pagado',
            'observaciones' => 'nullable|string',
        ]);

        Deuda::create($request->all());

        return redirect()->route('admin.deudas.index')->with('success', 'Deuda registrada correctamente.');
    }

    public function show(Deuda $deuda)
    {
        return view('admin.deudas.show', compact('deuda'));
    }

    public function edit(Deuda $deuda)
    {
        $clientes = Cliente::all();
        return view('admin.deudas.edit', compact('deuda', 'clientes'));
    }

    public function update(Request $request, Deuda $deuda)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'monto' => 'required|numeric',
            'fecha' => 'required|date',
            'estado' => 'required|in:pendiente,abonado,pagado',
            'observaciones' => 'nullable|string',
        ]);

        $deuda->update($request->all());

        return redirect()->route('admin.deudas.index')->with('success', 'Deuda actualizada.');
    }

    public function destroy(Deuda $deuda)
    {
        $deuda->delete();
        return redirect()->route('admin.deudas.index')->with('success', 'Deuda eliminada.');
    }
}
