@extends('layouts.admin')

@section('title', 'Vehículos')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-extrabold text-[#002366] flex items-center gap-2">
            <i class="bi bi-truck text-[#b40000] text-3xl"></i> Vehículos Registrados
        </h2>

        <a href="{{ route('admin.vehiculos.create') }}"
           class="btn-rojo text-sm">
            <i class="bi bi-plus-circle-fill"></i> Nuevo Vehículo
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-6 relative" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full border border-gray-300 text-sm">
            <thead class="bg-gray-100 text-[#002366] uppercase text-center">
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
                                @case('en servicio')
                                    <span class="inline-block bg-yellow-400 text-black px-3 py-1 rounded-full text-xs">En servicio</span>
                                    @break
                                @default
                                    <span class="inline-block bg-gray-500 text-white px-3 py-1 rounded-full text-xs">Mantenimiento</span>
                            @endswitch
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex justify-center gap-x-4">
                                <a href="{{ route('admin.vehiculos.edit', $vehiculo) }}"
                                   class="text-white text-xs px-3 py-1 rounded shadow-sm"
                                   style="background-color: #002366;">
                                    <i class="bi bi-pencil-square me-1"></i> Editar
                                </a>

                                <form action="{{ route('admin.vehiculos.destroy', $vehiculo) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Eliminar este vehículo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-white text-xs px-3 py-1 rounded shadow-sm"
                                            style="background-color: #b40000;">
                                        <i class="bi bi-trash-fill me-1"></i> Eliminar
                                    </button>
                                </form>
                            </div>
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

    {{-- Botón de Volver --}}
    <div class="mt-6">
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 text-sm text-white px-4 py-2 rounded shadow-sm"
           style="background-color: #6c757d;">
            <i class="bi bi-arrow-left-circle"></i> Volver
        </a>
    </div>

</div>
@endsection
