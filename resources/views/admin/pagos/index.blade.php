@extends('layouts.admin')

@section('title', 'Listado de Pagos')

@section('content')
<div class="container py-6">
    <h2 class="text-2xl font-bold text-[#002366] mb-6 flex items-center gap-2">
        <i class="bi bi-cash-stack"></i> Historial de Pagos
    </h2>

    {{-- Botones superiores --}}
    <div class="mb-4 flex flex-wrap gap-4">
        <a href="{{ route('admin.inicio') }}" class="btn-rojo">
            <i class="bi bi-arrow-left-circle"></i> Volver al Panel
        </a>

        <a href="{{ route('admin.pagos.create') }}" class="btn-rojo">
            <i class="bi bi-plus-circle"></i> Nuevo Pago
        </a>
    </div>

    {{-- Tabla de pagos --}}
    <div class="overflow-auto rounded shadow bg-white">
        <table class="table-auto w-full text-sm">
            <thead class="bg-gray-100 text-[#002366] font-bold border-b border-gray-300">
                <tr>
                    <th class="px-4 py-2">N°</th>
                    <th class="px-4 py-2">Cliente</th>
                    <th class="px-4 py-2">Deuda Asociada</th>
                    <th class="px-4 py-2 text-right">Monto (S/.)</th>
                    <th class="px-4 py-2">Fecha</th>
                    <th class="px-4 py-2">Método</th>
                    <th class="px-4 py-2">Estado</th>
                    <th class="px-4 py-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pagos as $pago)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $pago->cliente->nombre }}</td>
                        <td class="px-4 py-2">
                            @if($pago->deuda)
                                <span class="text-gray-700">
                                    Deuda #{{ $pago->deuda->id }}<br>
                                    S/ {{ number_format($pago->deuda->monto, 2) }} ({{ ucfirst($pago->deuda->estado) }})
                                </span>
                            @else
                                <span class="text-gray-400 italic">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right">S/ {{ number_format($pago->abono, 2) }}</td>
                        <td class="px-4 py-2">{{ $pago->fecha }}</td>
                        <td class="px-4 py-2">{{ $pago->metodo ?? '—' }}</td>
                        <td class="px-4 py-2">
                            @if ($pago->estado === 'completado')
                                <span class="text-green-600 font-semibold">Completado</span>
                            @else
                                <span class="text-yellow-600 font-semibold">Pendiente</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 flex flex-wrap gap-2">
                            <a href="{{ route('admin.pagos.show', $pago) }}" class="btn-gris">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                            <a href="{{ route('admin.pagos.edit', $pago) }}" class="btn-azul">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <form action="{{ route('admin.pagos.destroy', $pago) }}" method="POST" onsubmit="return confirm('¿Eliminar este pago?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-rojo"><i class="bi bi-trash"></i> Borrar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-gray-500">No hay pagos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
