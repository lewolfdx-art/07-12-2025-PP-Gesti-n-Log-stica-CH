<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Cliente;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index($cliente_id)
    {
        $cliente = Cliente::with('pedidos')->findOrFail($cliente_id);
        return view('pedidos.index', compact('cliente'));
    }

    public function create($cliente_id)
    {
        $cliente = Cliente::findOrFail($cliente_id);
        return view('pedidos.create', compact('cliente'));
    }

    public function store(Request $request, $cliente_id)
    {
        $request->validate([
            'fecha' => 'required|date',
            'metros_cubicos' => 'required|numeric|min:1',
            'tipo_concreto' => 'nullable|string|max:255',
            'direccion_entrega' => 'nullable|string|max:255',
            'estado' => 'required|in:pendiente,entregado,cancelado',
        ]);

        Pedido::create([
            'cliente_id' => $cliente_id,
            'fecha' => $request->fecha,
            'metros_cubicos' => $request->metros_cubicos,
            'tipo_concreto' => $request->tipo_concreto,
            'direccion_entrega' => $request->direccion_entrega,
            'estado' => $request->estado,
        ]);

        return redirect()->route('pedidos.index', $cliente_id)->with('success', 'Pedido registrado.');
    }

    public function show(Pedido $pedido)
    {
        return view('pedidos.show', compact('pedido'));
    }

    public function edit(Pedido $pedido)
    {
        return view('pedidos.edit', compact('pedido'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'fecha' => 'required|date',
            'metros_cubicos' => 'required|numeric|min:1',
            'tipo_concreto' => 'nullable|string|max:255',
            'direccion_entrega' => 'nullable|string|max:255',
            'estado' => 'required|in:pendiente,entregado,cancelado',
        ]);

        $pedido->update($request->all());

        return redirect()->route('pedidos.index', $pedido->cliente_id)->with('success', 'Pedido actualizado.');
    }

    public function destroy(Pedido $pedido)
    {
        $cliente_id = $pedido->cliente_id;
        $pedido->delete();
        return redirect()->route('pedidos.index', $cliente_id)->with('success', 'Pedido eliminado.');
    }
}
