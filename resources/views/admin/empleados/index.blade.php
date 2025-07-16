@extends('layouts.admin')

@section('title', 'Empleados Registrados')

@section('content')
<div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
    <div class="flex items-center gap-4">
        <a href="{{ route('dashboard') }}" 
           class="inline-block px-4 py-2 bg-gray-300 text-[#002366] font-semibold rounded hover:bg-gray-400 transition">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
        <h2 class="text-2xl font-extrabold text-[#002366]">Empleados Registrados</h2>
    </div>

    <a href="{{ route('admin.empleados.create') }}"
       class="px-6 py-2 rounded 
              bg-gradient-to-br from-red-600 to-red-700 
              text-white font-semibold 
              shadow-lg 
              hover:from-red-700 hover:to-red-800 
              transition duration-300 ease-in-out 
              transform hover:scale-105">
        <i class="bi bi-person-plus-fill mr-2"></i> Registrar nuevo empleado
    </a>
</div>

@if($empleados->isEmpty())
    <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded shadow mb-6">
        <i class="bi bi-exclamation-triangle-fill"></i> No hay empleados registrados.
    </div>
@else
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded shadow">
            <thead class="bg-gray-100 text-[#002366] font-bold">
                <tr>
                    <th class="py-3 px-4">Nombre</th>
                    <th class="py-3 px-4">Cargo</th>
                    <th class="py-3 px-4">Teléfono</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Estado</th>
                    <th class="py-3 px-4">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($empleados as $empleado)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 px-4">{{ $empleado->nombre }}</td>
                        <td class="py-2 px-4">{{ $empleado->cargo }}</td>
                        <td class="py-2 px-4">{{ $empleado->telefono }}</td>
                        <td class="py-2 px-4">{{ $empleado->email }}</td>
                        <td class="py-2 px-4">
                            @if ($empleado->estado === 'activo')
                                <span class="text-green-600 font-semibold">Activo</span>
                            @else
                                <span class="text-red-600 font-semibold">Inactivo</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 flex flex-wrap gap-2">
                            <a href="{{ route('admin.empleados.edit', $empleado) }}" 
                               class="px-4 py-1 bg-blue-600 text-white rounded hover:bg-blue-800 transition duration-200 ease-in-out">
                                Editar
                            </a>
                            <form action="{{ route('admin.empleados.destroy', $empleado) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('¿Eliminar este empleado?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-4 py-1 
                                               rounded 
                                               bg-gradient-to-br from-red-600 to-red-700 
                                               text-white font-semibold 
                                               shadow-md 
                                               hover:from-red-700 hover:to-red-800 
                                               transition duration-300 ease-in-out 
                                               transform hover:scale-105">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
