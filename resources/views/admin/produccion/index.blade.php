@extends('layouts.admin')

@section('title', 'Producción de Concreto')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">
    <h2 class="text-3xl font-bold text-[#002366] mb-6 flex items-center gap-3">
        <i class="bi bi-truck text-[#b40000] text-4xl"></i> Producción de Concreto
    </h2>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('admin.inicio') }}"
           class="flex items-center bg-gray-200 text-[#002366] px-4 py-2 rounded-xl shadow hover:bg-gray-300 transition">
            <i class="bi bi-arrow-left-circle me-2 text-lg"></i> Volver al Panel
        </a>

        <a href="{{ route('admin.produccion.create') }}"
        class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow hover:shadow-lg transition">
         <i class="bi bi-plus-circle text-white text-base"></i>
         <span class="text-white">Nueva Producción</span>
     </a>
    </div>

    <div class="bg-white shadow-md rounded-xl overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-[#002366] font-semibold">
                <tr>
                    <th class="px-6 py-3 text-left">ID</th>
                    <th class="px-6 py-3 text-left">Fecha</th>
                    <th class="px-6 py-3 text-left">Volumen (m³)</th>
                    <th class="px-6 py-3 text-left">Observaciones</th>
                    <th class="px-6 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($producciones as $produccion)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $produccion->id }}</td>
                        <td class="px-6 py-4">{{ $produccion->fecha }}</td>
                        <td class="px-6 py-4">{{ number_format($produccion->volumen_m3, 2) }}</td>
                        <td class="px-6 py-4">{{ $produccion->observaciones ?? '—' }}</td>
                        <td class="px-6 py-4 flex gap-2">
                            <a href="{{ route('admin.produccion.show', $produccion) }}"
                               class="inline-flex items-center px-3 py-1 bg-blue-500 text-white text-xs rounded-lg shadow hover:bg-blue-600 transition">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.produccion.edit', $produccion) }}"
                               class="inline-flex items-center px-3 py-1 bg-yellow-400 text-[#002366] text-xs rounded-lg shadow hover:bg-yellow-500 transition">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-6 py-4 text-gray-500">
                            No se han registrado producciones aún.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
