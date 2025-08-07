@extends('layouts.admin')

@section('title', 'Vehículos')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- 🏷️ Encabezado --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-3xl font-extrabold text-[#002366] flex items-center gap-2">
            <i class="bi bi-truck text-[#b40000] text-4xl"></i> Vehículos Registrados
        </h2>

        {{-- 🔴 Botón Volver al Panel --}}
        <a href="{{ route('admin.inicio') }}" class="btn-rojo">
            <i class="bi bi-arrow-left-circle"></i> Volver al Panel
        </a>
    </div>

    {{-- ✅ Botón para crear nuevo vehículo --}}
    <div class="mb-4">
        <a href="{{ route('admin.vehiculos.create') }}" 
           class="btn-rojo inline-flex items-center gap-2">
            <i class="bi bi-plus-circle"></i> Nuevo Vehículo
        </a>
    </div>

    {{-- ✅ Mensaje de éxito --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- 📋 Tabla de vehículos --}}
    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full border border-gray-300 text-sm">
            <thead class="bg-gray-100 text-[#002366] uppercase text-center font-semibold">
                <tr>
                    <th class="py-3 px-4">Placa</th>
                    <th class="py-3 px-4">Tipo</th>
                    <th class="py-3 px-4">Estado</th>
                    <th class="py-3 px-4">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-gray-800 text-center">
                @forelse ($vehiculos as $vehiculo)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4 font-medium">{{ $vehiculo->placa }}</td>
                        <td class="py-3 px-4">{{ $vehiculo->tipo }}</td>
                        <td class="py-3 px-4">
                            @switch($vehiculo->estado)
                                @case('disponible')
                                    <span class="inline-block bg-green-600 text-white px-3 py-1 rounded-full text-xs">Disponible</span>
                                    @break
                                @case('proceso de vaciado en curso')
                                    <span class="inline-block bg-yellow-400 text-black px-3 py-1 rounded-full text-xs">Vaciado en curso</span>
                                    @break
                                @default
                                    <span class="inline-block bg-gray-500 text-white px-3 py-1 rounded-full text-xs">{{ ucfirst($vehiculo->estado) }}</span>
                            @endswitch
                        </td>
                        <td class="py-3 px-4 flex flex-wrap justify-center gap-2">

                            {{-- 👁 Botón Mostrar --}}
                            <a href="{{ route('admin.vehiculos.show', $vehiculo) }}"
                               class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded hover:bg-green-700 transition">
                                <i class="bi bi-eye"></i> Ver
                            </a>

                            {{-- ✏ Botón Editar --}}
                            <a href="{{ route('admin.vehiculos.edit', $vehiculo) }}"
                               class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 transition">
                                <i class="bi bi-pencil-square"></i> Editar
                            </a>

                            {{-- 🗑 Botón Eliminar --}}
                            <form action="{{ route('admin.vehiculos.destroy', $vehiculo) }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Eliminar este vehículo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 transition">
                                    <i class="bi bi-trash-fill"></i> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-gray-500 py-6">No hay vehículos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
