<?php

namespace App\Http\Controllers;

use App\Models\Produccion;
use App\Models\Pedido;
use Illuminate\Http\Request;

class ProduccionController extends Controller
{
    public function index()
    {
        $producciones = Produccion::with('pedido.cliente')->latest()->paginate(10);
        return view('admin.produccion.index', compact('producciones'));
    }

    public function create()
    {
        $pedidos = Pedido::with('cliente')->latest()->get();
        return view('admin.produccion.create', compact('pedidos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pedido_id' => 'required|exists:pedidos,id',
            'fecha' => 'required|date',
            'volumen_m3' => 'required|numeric|min:0.1',
            'observaciones' => 'nullable|string',
        ]);

        Produccion::create($request->all());

        return redirect()->route('admin.produccion.index')->with('success', 'Producción registrada correctamente.');
    }

    public function show(Produccion $produccion)
    {
        return view('admin.produccion.show', compact('produccion'));
    }

    public function edit(Produccion $produccion)
    {
        $pedidos = Pedido::with('cliente')->latest()->get();
        return view('admin.produccion.edit', compact('produccion', 'pedidos'));
    }

    public function update(Request $request, Produccion $produccion)
    {
        $request->validate([
            'pedido_id' => 'required|exists:pedidos,id',
            'fecha' => 'required|date',
            'volumen_m3' => 'required|numeric|min:0.1',
            'observaciones' => 'nullable|string',
        ]);

        $produccion->update($request->all());

        return redirect()->route('admin.produccion.index')->with('success', 'Producción actualizada correctamente.');
    }

    public function destroy(Produccion $produccion)
    {
        $produccion->delete();

        return redirect()->route('admin.produccion.index')->with('success', 'Producción eliminada correctamente.');
    }
}
