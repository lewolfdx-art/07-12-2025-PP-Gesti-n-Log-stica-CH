@extends('layouts.admin')

@section('title', 'Lista de Clientes')

@section('content')
<div class="max-w-6xl mx-auto bg-[#f4f4f4] shadow-md rounded-xl p-6">

    {{-- 🧭 Encabezado con botón de volver --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-extrabold text-[#002366] flex items-center gap-2">
            <i class="bi bi-people-fill text-[#b40000] text-3xl"></i> Lista de Clientes
        </h2>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 text-white hover:bg-gray-900 font-medium rounded transition">
            <i class="bi bi-arrow-left-circle"></i> Volver al Panel
        </a>
    </div>

    {{-- ✅ Botón para crear nuevo cliente --}}
    <div class="flex justify-start mb-4 gap-3">
        <a href="{{ route('clientes.create') }}" class="btn-rojo inline-flex items-center gap-2">
            <i class="bi bi-plus-circle"></i> Registrar nuevo cliente
        </a>
    </div>

    {{-- 📋 Tabla de clientes --}}
    <div class="overflow-auto rounded-lg shadow">
        <table class="table-auto w-full bg-white rounded-md">
            <thead class="bg-white text-[#002366] font-semibold border-b-2 border-[#002366]">
                <tr class="text-left text-sm uppercase tracking-wider">
                    <th class="px-4 py-3">N°</th>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="px-4 py-3">DNI</th>
                    <th class="px-4 py-3">Correo</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @foreach($clientes as $cliente)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2 text-gray-500">{{ $cliente->id }}</td>
                    <td class="px-4 py-2">{{ $cliente->nombre }}</td>
                    <td class="px-4 py-2">{{ $cliente->dni }}</td> {{-- ✅ CORREGIDO --}}
                    <td class="px-4 py-2">{{ $cliente->email }}</td>
                    <td class="px-4 py-2">
                        @if ($cliente->estado === 'activo')
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-white bg-green-600 rounded-full">Activo</span>
                        @else
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-white bg-red-600 rounded-full">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 flex flex-wrap gap-2">
                        {{-- Ver --}}
                        <a href="{{ route('clientes.show', $cliente->id) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition">
                            <i class="bi bi-eye me-1"></i> Ver
                        </a>

                        {{-- Editar --}}
                        <a href="{{ route('clientes.edit', $cliente->id) }}" class="inline-flex items-center px-3 py-1.5 bg-yellow-500 text-white text-sm font-medium rounded hover:bg-yellow-600 transition">
                            <i class="bi bi-pencil me-1"></i> Editar
                        </a>

                        {{-- Eliminar --}}
                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este cliente?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition">
                                <i class="bi bi-trash me-1"></i> Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
