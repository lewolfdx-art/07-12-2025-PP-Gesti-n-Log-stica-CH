@extends('layouts.admin')

@section('title', 'Gestión de Clientes')

@section('content')
<div class="max-w-6xl mx-auto bg-[#f4f4f4] shadow-md rounded-xl p-6">

    {{-- 🏷️ Encabezado --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-extrabold text-[#002366] flex items-center gap-3">
            <i class="bi bi-people-fill text-[#b40000] text-3xl"></i> Gestión de Clientes
        </h2>

        {{-- 🔙 Botón Volver al Panel --}}
        <a href="{{ route('admin.inicio') }}" class="btn-rojo">
            <i class="bi bi-arrow-left-circle"></i> Volver al Panel
        </a>
    </div>

    {{-- 🔴 Botón para crear nuevo cliente --}}
    <div class="mb-6">
        <a href="{{ route('clientes.create') }}" class="btn-rojo inline-flex items-center gap-2">
            <i class="bi bi-person-plus-fill"></i> Nuevo Cliente
        </a>
    </div>

    {{-- ⚠️ Mensaje si no hay clientes --}}
    @if($clientes->isEmpty())
        <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded shadow mb-6">
            <i class="bi bi-exclamation-triangle-fill"></i> No hay clientes registrados.
        </div>
    @else
        {{-- 📋 Tabla de clientes --}}
        <div class="overflow-x-auto rounded-lg shadow bg-white">
            <table class="table-auto w-full text-sm">
                <thead class="bg-gray-100 text-[#002366] font-semibold border-b-2 border-[#002366]">
                    <tr class="text-left text-sm uppercase tracking-wider">
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">DNI</th>
                        <th class="px-4 py-3">Dirección</th>
                        <th class="px-4 py-3">Correo</th>
                        <th class="px-4 py-3">Monto Deuda (S/)</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @foreach ($clientes as $cliente)
                        <tr class="border-t hover:bg-gray-50 transition">
                            {{-- 🔢 Número de fila --}}
                            <td class="px-4 py-2 text-gray-600">{{ $loop->iteration }}</td>

                            {{-- 👤 Nombre --}}
                            <td class="px-4 py-2 font-semibold">{{ $cliente->nombre }}</td>

                            {{-- 🆔 DNI --}}
                            <td class="px-4 py-2">{{ $cliente->dni }}</td>

                            {{-- 🏠 Dirección --}}
                            <td class="px-4 py-2">{{ $cliente->direccion }}</td>

                            {{-- 📧 Correo --}}
                            <td class="px-4 py-2">{{ $cliente->email ?? '—' }}</td>

                            {{-- 💰 Monto de deuda --}}
                            <td class="px-4 py-2 font-bold text-red-700">
                                @if(!is_null($cliente->monto_deuda))
                                    S/ {{ number_format($cliente->monto_deuda, 2) }}
                                @else
                                    @php
                                        $monto = ($cliente->metros_cubicos ?? 0) * ($cliente->precio_m3 ?? 0);
                                    @endphp
                                    S/ {{ number_format($monto, 2) }}
                                @endif
                            </td>

                            {{-- 🟢 Estado --}}
                            <td class="px-4 py-2">
                                @if ($cliente->estado === 'activo')
                                    <span class="px-3 py-1 bg-green-600 text-white rounded-full text-xs">Activo</span>
                                @else
                                    <span class="px-3 py-1 bg-red-600 text-white rounded-full text-xs">Inactivo</span>
                                @endif
                            </td>

                            {{-- 🎯 Acciones --}}
                            <td class="px-4 py-2 flex flex-wrap justify-center gap-2">
                                {{-- 👁 Ver --}}
                                <a href="{{ route('clientes.show', $cliente->id) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm font-medium rounded hover:bg-green-700 transition">
                                    <i class="bi bi-eye me-1"></i> Ver
                                </a>

                                {{-- ✏ Editar --}}
                                <a href="{{ route('clientes.edit', $cliente->id) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition">
                                    <i class="bi bi-pencil me-1"></i> Editar
                                </a>

                                {{-- 🗑 Eliminar --}}
                                <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" 
                                      onsubmit="return confirm('¿Eliminar este cliente?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition">
                                        <i class="bi bi-trash me-1"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- 📄 Paginación --}}
    <div class="mt-6 flex justify-center">
        {{ $clientes->links() }}
    </div>
</div>
@endsection
