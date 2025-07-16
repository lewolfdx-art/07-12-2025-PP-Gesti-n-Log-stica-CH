@extends('layouts.admin')

@section('title', 'Lista de Deudas')

@section('content')
<div class="container py-6">
    <h2 class="text-2xl font-bold text-[#b40000] mb-4 flex items-center gap-2">
        <i class="bi bi-cash-coin"></i> Lista de Deudas
    </h2>

    {{-- Botón volver al panel --}}
    <div class="mb-5">
        <a href="{{ route('admin.dashboard') }}" 
           class="inline-block bg-red-700 text-white px-6 py-2 rounded-xl shadow text-sm font-semibold border border-red-800">
            <i class="bi bi-house-door-fill me-1"></i> Volver al Panel
        </a>
    </div>
    {{-- Botón para registrar nueva deuda --}}
    <div class="mb-5">
        <a href="{{ route('admin.deudas.create') }}" 
        class="inline-block bg-green-700 text-white px-6 py-2 rounded-xl shadow text-sm font-semibold border border-green-800">
            <i class="bi bi-plus-circle-fill me-1"></i> Nueva Deuda
        </a>
    </div>
    {{-- Cliente filtrado --}}
    @if($cliente)
        <div class="mb-4 p-4 bg-yellow-100 text-yellow-900 rounded">
            <strong>Mostrando deudas del cliente:</strong> {{ $cliente->nombre }}
        </div>

        <div class="mb-4 flex flex-wrap gap-4">
            <a href="{{ route('deuda-masiva.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left-circle"></i> Volver a Deuda Masiva
            </a>
            <a href="{{ route('admin.deudas.index') }}" class="btn btn-outline-dark">
                Ver todas las deudas
            </a>
        </div>
    @endif

    {{-- Tabla --}}
    <div class="overflow-auto rounded shadow bg-white">
        <table class="table-auto w-full text-sm">
            <thead class="bg-gray-100 text-[#002366] font-bold border-b border-gray-300">
                <tr>
                    <th class="px-4 py-2">N°</th>
                    <th class="px-4 py-2">Cliente</th>
                    <th class="px-4 py-2">Monto Total (S/)</th>
                    <th class="px-4 py-2">Abonado (S/)</th>
                    <th class="px-4 py-2">Saldo (S/)</th>
                    <th class="px-4 py-2">Fecha</th>
                    <th class="px-4 py-2">Estado</th>
                    <th class="px-4 py-2">Observaciones</th>
                    <th class="px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deudas as $deuda)
                    @php
                        $abonado = $deuda->monto_abonado;
                        $saldo = $deuda->monto_restante;
                    @endphp
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $deuda->cliente->nombre }}</td>
                        <td class="px-4 py-2 text-right">S/ {{ number_format($deuda->monto, 2) }}</td>
                        <td class="px-4 py-2 text-green-700 text-right">S/ {{ number_format($abonado, 2) }}</td>
                        <td class="px-4 py-2 text-red-600 text-right">S/ {{ number_format($saldo, 2) }}</td>
                        <td class="px-4 py-2">{{ $deuda->fecha }}</td>
                        <td class="px-4 py-2">
                            @if($deuda->estado === 'pendiente')
                                <span class="text-red-600 font-semibold">Pendiente</span>
                            @elseif($deuda->estado === 'abonado')
                                <span class="text-yellow-600 font-semibold">Abonado</span>
                            @else
                                <span class="text-green-600 font-semibold">Pagado</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $deuda->observaciones ?? '-' }}</td>
                        <td class="px-4 py-2 flex flex-wrap gap-2">
                            <a href="{{ route('admin.deudas.show', $deuda) }}" class="btn-gris">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                            <a href="{{ route('admin.deudas.edit', $deuda) }}" class="btn-azul">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <form action="{{ route('admin.deudas.destroy', $deuda) }}" method="POST" onsubmit="return confirm('¿Eliminar esta deuda?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-rojo"><i class="bi bi-trash"></i> Borrar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-gray-500">No hay deudas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
