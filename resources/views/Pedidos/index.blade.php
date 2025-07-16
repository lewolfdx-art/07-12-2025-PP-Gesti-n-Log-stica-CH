@extends('layouts.admin')

@section('title', 'Pedidos del Cliente')

@section('content')
<div class="max-w-5xl mx-auto">
    <h2 class="text-2xl font-bold mb-2 text-[#002366] flex items-center gap-2">
        <i class="bi bi-truck"></i> Pedidos de {{ $cliente->nombre }}
    </h2>

    <!-- DNI -->
    <p class="text-gray-600 mb-2">DNI: <strong>{{ $cliente->dni }}</strong></p>

    <!-- Botón volver -->
    <a href="{{ route('clientes.show', $cliente->id) }}" class="btn-gris inline-block mb-4">
        <i class="bi bi-arrow-left-circle"></i> Volver al Cliente
    </a>

    <a href="{{ route('pedidos.create', $cliente->id) }}" class="btn-azul mb-6 inline-block">
        <i class="bi bi-plus-circle"></i> Nuevo Pedido
    </a>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full text-sm text-center">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Fecha</th>
                    <th class="px-4 py-3">m³</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3">Dirección</th>
                    <th class="px-4 py-3">Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cliente->pedidos as $pedido)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($pedido->fecha)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ number_format($pedido->metros_cubicos, 2) }}</td>
                        <td class="px-4 py-3">{{ $pedido->tipo_concreto ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $pedido->direccion_entrega }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                {{ $pedido->estado === 'pendiente' ? 'bg-yellow-100 text-yellow-800' :
                                   ($pedido->estado === 'entregado' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($pedido->estado) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-gray-500 italic">No hay pedidos registrados aún.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
