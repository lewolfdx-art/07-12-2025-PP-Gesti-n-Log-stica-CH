<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    public function index()
    {
        $vehiculos = Vehiculo::all();
        return view('admin.vehiculos.index', compact('vehiculos'));
    }

    public function create()
    {
        return view('admin.vehiculos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|string|max:20|unique:vehiculos,placa',
            'tipo' => 'required|string|max:50',
            'marca' => 'required|string|max:50',
            'estado' => 'required|in:disponible,proceso de vaciado en curso,en mantenimiento',
            'tipo_falla' => 'nullable|string|max:50',
            'parte_vehiculo' => 'nullable|string|max:100',
            'descripcion_falla' => 'nullable|string|max:500',
        ]);

        $data = $request->only([
            'placa', 'tipo', 'marca', 'estado',
            'tipo_falla', 'parte_vehiculo', 'descripcion_falla'
        ]);

        Vehiculo::create($data);

        return redirect()->route('admin.vehiculos.index')->with('success', 'Vehículo registrado correctamente.');
    }

    public function edit(Vehiculo $vehiculo)
    {
        return view('admin.vehiculos.edit', compact('vehiculo'));
    }

    public function update(Request $request, Vehiculo $vehiculo)
    {
        $request->validate([
            'placa' => 'required|string|max:20|unique:vehiculos,placa,' . $vehiculo->id,
            'tipo' => 'required|string|max:50',
            'marca' => 'required|string|max:50',
            'estado' => 'required|in:disponible,proceso de vaciado en curso,en mantenimiento',
            'tipo_falla' => 'nullable|string|max:50',
            'parte_vehiculo' => 'nullable|string|max:100',
            'descripcion_falla' => 'nullable|string|max:500',
        ]);

        $data = $request->only([
            'placa', 'tipo', 'marca', 'estado',
            'tipo_falla', 'parte_vehiculo', 'descripcion_falla'
        ]);

        $vehiculo->update($data);

        return redirect()->route('admin.vehiculos.index')->with('success', 'Vehículo actualizado correctamente.');
    }

    public function destroy(Vehiculo $vehiculo)
    {
        $vehiculo->delete();
        return redirect()->route('admin.vehiculos.index')->with('success', 'Vehículo eliminado.');
    }

    public function show(Vehiculo $vehiculo)
    {
        return view('admin.vehiculos.show', compact('vehiculo'));
    }
}
    