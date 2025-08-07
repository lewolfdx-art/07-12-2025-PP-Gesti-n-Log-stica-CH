@extends('layouts.admin')

@section('title', 'Empleados Registrados')

@section('content')
<div class="max-w-7xl mx-auto bg-[#f4f4f4] shadow-md rounded-xl p-6">

    {{-- 🏷️ Encabezado con botón de volver --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-extrabold text-[#002366] flex items-center gap-2">
            <i class="bi bi-person-badge-fill text-[#b40000] text-3xl"></i> Empleados Registrados
        </h2>

        {{-- 🔴 Botón Volver al Panel --}}
        <a href="{{ route('admin.inicio') }}" class="btn-rojo">
            <i class="bi bi-arrow-left-circle"></i> Volver al Panel
        </a>
    </div>

    {{-- ✅ Botón para registrar nuevo empleado --}}
    <div class="mb-4">
        <a href="{{ route('admin.empleados.create') }}" class="btn-rojo inline-flex items-center gap-2">
            <i class="bi bi-person-plus-fill"></i> Registrar nuevo empleado
        </a>
    </div>

    {{-- ⚠️ Mensaje si no hay empleados --}}
    @if($empleados->isEmpty())
        <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded shadow mb-6">
            <i class="bi bi-exclamation-triangle-fill"></i> No hay empleados registrados.
        </div>
    @else
        {{-- 📋 Tabla de empleados --}}
        <div class="overflow-x-auto rounded shadow bg-white">
            <table class="min-w-full border border-gray-300 text-sm">
                <thead class="bg-gray-100 text-[#002366] font-bold border-b border-gray-300">
                    <tr>
                        <th class="py-3 px-4">Nombre</th>
                        <th class="py-3 px-4">DNI</th>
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
                            <td class="py-2 px-4">{{ $empleado->dni }}</td>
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

                                {{-- 👁 Botón Mostrar --}}
                                <a href="{{ route('admin.empleados.show', $empleado) }}" 
                                   class="px-4 py-1 bg-green-600 text-white rounded hover:bg-green-800 transition duration-200 ease-in-out">
                                    Ver
                                </a>

                                {{-- ✏ Botón Editar --}}
                                <a href="{{ route('admin.empleados.edit', $empleado) }}" 
                                   class="px-4 py-1 bg-blue-600 text-white rounded hover:bg-blue-800 transition duration-200 ease-in-out">
                                    Editar
                                </a>

                                {{-- 🗑 Botón Eliminar --}}
                                <form action="{{ route('admin.empleados.destroy', $empleado) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('¿Eliminar este empleado?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-4 py-1 bg-red-600 text-white rounded hover:bg-red-800 transition duration-300 ease-in-out">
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
</div>
@endsection
