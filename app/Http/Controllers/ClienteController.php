<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        // Validación de los campos
        $request->validate([
            // Validación cliente
            'nombre' => 'required|string|max:255',
            'dni' => 'required|digits:8|unique:clientes,dni',
            'direccion' => 'required|string',
            'telefono' => 'nullable|regex:/^(\+51)?\s?\d{9}$/',
            'email_username' => 'nullable|regex:/^[a-zA-Z0-9._%+-]+$/',
            'email_domain' => 'nullable|in:@gmail.com,@hotmail.com,@outlook.com,@live.com,@yahoo.com,@yahoo.es,@icloud.com,@me.com,@msn.com,@aol.com,@protonmail.com,@zoho.com,@gmx.com,@mail.com,@yandex.com,@tutanota.com',
            'estado' => 'required|in:activo,inactivo',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',

            // Validación del pedido
            'fecha' => 'nullable|date',
            'metros_cubicos' => 'nullable|numeric|min:0.1',
            'tipo_concreto' => 'nullable|string|max:255',
            'direccion_entrega' => 'nullable|string|max:255',
            'estado_pedido' => 'nullable|in:pendiente,entregado,cancelado',
        ]);

        // Combinar el email si se ingresaron las dos partes
        if ($request->filled('email_username') && $request->filled('email_domain')) {
            $request->merge([
                'email' => $request->email_username . $request->email_domain
            ]);
        }

        // Crear cliente
        $cliente = Cliente::create($request->only([
            'nombre',
            'dni',
            'direccion',
            'telefono',
            'email',
            'estado',
            'lat',
            'lng',
        ]));

        // Crear pedido si se ingresaron datos
        if ($request->filled('fecha') && $request->filled('metros_cubicos')) {
            Pedido::create([
                'cliente_id' => $cliente->id,
                'fecha_entrega' => $request->fecha,
                'volumen_m3' => $request->metros_cubicos,
                'tipo_concreto' => $request->tipo_concreto,
                'direccion_entrega' => $request->direccion_entrega ?: $cliente->direccion,
                'estado' => $request->estado_pedido ?? 'pendiente',
            ]);
        }

        return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'dni' => 'required|digits:8|unique:clientes,dni,' . $cliente->id,
            'direccion' => 'required|string',
            'telefono' => 'nullable|regex:/^(\+51)?\s?\d{9}$/',
            'email' => 'nullable|email|max:255',
            'estado' => 'required|in:activo,inactivo',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        $cliente->update($request->only([
            'nombre',
            'dni',
            'direccion',
            'telefono',
            'email',
            'estado',
            'lat',
            'lng',
        ]));

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado.');
    }
}
