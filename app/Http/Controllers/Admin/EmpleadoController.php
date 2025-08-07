<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Empleado;

class EmpleadoController extends Controller
{
    /**
     * Mostrar la lista de empleados.
     */
    public function index()
    {
        $empleados = Empleado::all();
        return view('admin.empleados.index', compact('empleados'));
    }

    /**
     * Mostrar el formulario para crear un nuevo empleado.
     */
    public function create()
    {
        return view('admin.empleados.create');
    }

    /**
     * Almacenar un nuevo empleado en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni' => 'required|digits:8|unique:empleados,dni',
            'correo' => 'nullable|email|unique:empleados,correo',
            'telefono' => 'nullable|string|max:15',
            'cargo' => 'required|string|max:50',
        ]);

        Empleado::create($request->all());

        return redirect()->route('admin.empleados.index')
                         ->with('success', 'Empleado creado correctamente.');
    }

    /**
     * Mostrar los detalles de un empleado específico.
     */
    public function show(Empleado $empleado)
    {
        return view('admin.empleados.show', compact('empleado'));
    }

    /**
     * Mostrar el formulario para editar un empleado existente.
     */
    public function edit(Empleado $empleado)
    {
        return view('admin.empleados.edit', compact('empleado'));
    }

    /**
     * Actualizar los datos de un empleado en la base de datos.
     */
    public function update(Request $request, Empleado $empleado)
    {
        // Armar el correo
        $email = $request->input('email_user') . $request->input('email_domain');
    
        // Validación de los campos enviados desde el formulario
        $request->validate([
            'nombre' => 'required|string|max:100',
            'email_user' => 'required|string',
            'email_domain' => 'required|string',
            'telefono' => 'nullable|string|max:15',
            'cargo' => 'required|string|max:50',
            'estado' => 'required|in:activo,inactivo',
        ]);
        $empleado->update([
            'nombre' => $request->nombre,
            'email' => $email,
            'telefono' => $request->telefono,
            'cargo' => $request->cargo,
            'estado' => $request->estado,
        ]);
    
        return redirect()->route('admin.empleados.index')->with('success', 'Empleado actualizado correctamente.');
    }
    /**
     * Eliminar un empleado de la base de datos.
     */
    public function destroy(Empleado $empleado)
    {
        $empleado->delete();

        return redirect()->route('admin.empleados.index')
                         ->with('success', 'Empleado eliminado correctamente.');
    }
}
