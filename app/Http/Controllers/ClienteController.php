<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * 📋 Listar clientes con paginación
     */
    public function index()
    {
        $clientes = Cliente::orderBy('id', 'desc')->paginate(10);

        return view('clientes.index', compact('clientes'));
    }

    /**
     * 🆕 Mostrar formulario para crear cliente
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * 💾 Guardar nuevo cliente en la BD
     */
    public function store(Request $request)
    {
        // 🚨 Quitar el dd() porque frena la ejecución
        // dd($request->all());

        $request->validate([
            'nombre' => 'required|string|max:255',
            'dni' => 'required|digits:8|unique:clientes,dni',
            'direccion' => 'required|string',
            'telefono' => 'nullable|digits:9',
            'email_username' => 'nullable|regex:/^[a-zA-Z0-9._%+-]+$/',
            'email_domain' => 'nullable|in:@gmail.com,@hotmail.com,@outlook.com,@live.com,@yahoo.com,@yahoo.es,@icloud.com,@me.com,@msn.com,@aol.com,@protonmail.com,@zoho.com,@gmx.com,@mail.com,@yandex.com,@tutanota.com',
            'estado' => 'required|in:activo,inactivo',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',

            // Pedido y deuda
            'fecha' => 'nullable|date',
            'metros_cubicos' => 'nullable|numeric|min:0.1',
            'precio_m3' => 'required|numeric|min:0',
            'tipo_concreto' => 'nullable|string|max:255',
            'direccion_entrega' => 'nullable|string|max:255',
            'estado_pedido' => 'nullable|in:pendiente,entregado,cancelado',
            'estado_deuda' => 'nullable|in:pendiente,abonado,pagado',
            'observaciones_deuda' => 'nullable|string|max:500',
        ]);

        // ✅ Combinar email si se ingresaron las dos partes
        if ($request->filled('email_username') && $request->filled('email_domain')) {
            $request->merge([
                'email' => $request->email_username . $request->email_domain
            ]);
        }

        $metrosCubicos = floatval($request->metros_cubicos ?? 0);
        $precioM3 = floatval($request->precio_m3 ?? 0);

        // 🔥 Cambio importante: ahora usamos filled() para tomar monto_deuda solo si vino en el request
        $montoDeuda = $request->filled('monto_deuda')
            ? floatval($request->monto_deuda)
            : $metrosCubicos * $precioM3;

        // ✅ Crear cliente
        $cliente = Cliente::create([
            'nombre' => $request->nombre,
            'dni' => $request->dni,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'estado' => $request->estado,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'metros_cubicos' => $metrosCubicos,
            'precio_m3' => $precioM3,
            'monto_deuda' => $montoDeuda,
            'tipo_concreto' => $request->tipo_concreto,
            'estado_deuda' => $request->estado_deuda,
            'observaciones_deuda' => $request->observaciones_deuda,
        ]);

        // ✅ Crear pedido si hay datos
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

    /**
     * 👁 Mostrar detalle de cliente
     */
    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    /**
     * ✏ Mostrar formulario de edición
     */
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * 🔄 Actualizar cliente en la BD
     */
    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'dni' => 'required|digits:8|unique:clientes,dni,' . $cliente->id,
            'direccion' => 'required|string',
            'telefono' => 'nullable|digits:9',
            'email' => 'nullable|email|max:255',
            'estado' => 'required|in:activo,inactivo',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',

            'metros_cubicos' => 'nullable|numeric|min:0.1',
            'precio_m3' => 'required|numeric|min:0',
            'tipo_concreto' => 'nullable|string|max:255',
            'estado_deuda' => 'nullable|in:pendiente,abonado,pagado',
            'observaciones_deuda' => 'nullable|string|max:500',
        ]);

        $metrosCubicos = floatval($request->metros_cubicos ?? 0);
        $precioM3 = floatval($request->precio_m3 ?? 0);

        // 🔥 Igual cambio en update()
        $montoDeuda = $request->filled('monto_deuda')
            ? floatval($request->monto_deuda)
            : $metrosCubicos * $precioM3;

        $cliente->update([
            'nombre' => $request->nombre,
            'dni' => $request->dni,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'estado' => $request->estado,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'metros_cubicos' => $metrosCubicos,
            'precio_m3' => $precioM3,
            'monto_deuda' => $montoDeuda,
            'tipo_concreto' => $request->tipo_concreto,
            'estado_deuda' => $request->estado_deuda,
            'observaciones_deuda' => $request->observaciones_deuda,
        ]);

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    /**
     * 🗑 Eliminar cliente
     */
    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
    }
}
