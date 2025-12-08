<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index()
    {
        $empleados = Empleado::all();
        return view('admin.empleados.index', compact('empleados'));
    }

    public function create()
    {
        return view('admin.empleados.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:100',
            'dni'          => 'required|digits:8|unique:empleados,dni',
            'email_user'   => 'required|string',
            'email_domain' => 'required|string',
            'telefono'     => 'nullable|string|max:15',
            'cargo'        => 'required|string|max:50',
            'estado'       => 'required|in:activo,inactivo',
        ]);

        $email = $request->email_user . $request->email_domain;

        Empleado::create([
            'nombre'   => $request->nombre,
            'dni'      => $request->dni,
            'email'    => $email,
            'telefono' => $request->telefono,
            'cargo'    => $request->cargo,
            'estado'   => $request->estado,
        ]);

        return redirect()->route('admin.empleados.index')
                         ->with('success', 'Empleado creado correctamente.');
    }

    public function edit(Empleado $empleado)
    {
        return view('admin.empleados.edit', compact('empleado'));
    }

    public function update(Request $request, Empleado $empleado)
    {
        $request->validate([
            'nombre'       => 'required|string|max:100',
            'dni'          => 'required|digits:8|unique:empleados,dni,' . $empleado->id,
            'email_user'   => 'required|string',
            'email_domain' => 'required|string',
            'telefono'     => 'nullable|string|max:15', 
            'cargo'        => 'required|string|max:50',
            'estado'       => 'required|in:activo,inactivo',
        ]);

        $email = $request->email_user . $request->email_domain;

        $empleado->update([
            'nombre'   => $request->nombre,
            'dni'      => $request->dni,
            'email'    => $email,
            'telefono' => $request->telefono,
            'cargo'    => $request->cargo,
            'estado'   => $request->estado,
        ]);

        return redirect()->route('admin.empleados.index')
                         ->with('success', 'Empleado actualizado correctamente.');
    }
    public function show(Empleado $empleado)
    {
        return view(' admin.empleados.show', compact('empleado'));
    }

}
