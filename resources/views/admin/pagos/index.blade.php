@extends('layouts.admin')

@section('title', 'Listado de Pagos')

@section('content')
<div class="w-full px-5 py-7 bg-white shadow-md rounded-xl">

    {{-- Encabezado --}}
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-extrabold text-gray-800">
            Historial de Pagos
        </h2>
        <a href="{{ route('admin.inicio') }}" class="btn-rojo">
            <i class="bi bi-arrow-left-circle"></i> Volver al Panel
        </a>
    </div>

    {{-- Botón para crear un nuevo pago --}}
    <div class="mb-6">
        <a href="{{ route('admin.pagos.create') }}" 
           class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
            Nuevo Pago
        </a>
    </div>

    {{-- Tabla de pagos --}}
    <div class="overflow-x-auto rounded-lg shadow border border-gray-200">
        <table class="table-auto w-full text-base">
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm border-b border-gray-300 sticky top-0 z-10">
                <tr>
                    <th class="px-6 py-3 text-left">#</th>
                    <th class="px-6 py-3 text-left">Cliente</th>
                    <th class="px-6 py-3 text-right text-red-700">Monto Total</th>
                    <th class="px-6 py-3 text-right text-green-700">Abono</th>
                    <th class="px-6 py-3 text-right text-purple-700">Saldo Deuda</th>
                    <th class="px-6 py-3 text-left">Fecha</th>
                    <th class="px-6 py-3 text-left">Método</th>
                    <th class="px-6 py-3 text-center">Estado</th>
                    <th class="px-6 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            {{-- Contenido dinámico de la tabla --}}
            <tbody class="divide-y divide-gray-200">
                @php
                    // Se usará para llevar el saldo restante de cada cliente
                    $deudaPorCliente = [];
                @endphp

                @forelse ($pagos as $pago)
                    @php
                        $clienteId = $pago->cliente_id;

                        // Si es el primer pago del cliente, se registra el monto total original
                        if (!isset($deudaPorCliente[$clienteId])) {
                            $deudaPorCliente[$clienteId] = $pago->monto_total;
                        } else {
                            // Si ya hubo pagos anteriores de ese cliente,
                            // el monto total mostrado debe ser el saldo restante
                            $deudaPorCliente[$clienteId] = $deudaPorCliente[$clienteId] - $pago->abono;

                            // Sobrescribimos el monto total a mostrar en esta fila
                            $pago->monto_total = $deudaPorCliente[$clienteId];
                        }
                    @endphp

                    <tr class="hover:bg-teal-50 transition">
                        {{-- Número de registro --}}
                        <td class="px-6 py-4 text-gray-600">{{ $loop->iteration }}</td>

                        {{-- Cliente --}}
                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $pago->cliente->nombre }}</td>

                        {{-- Monto Total dinámico (cambia según pagos parciales) --}}
                        <td class="px-6 py-4 text-right text-red-700 font-bold">
                            S/ {{ number_format($pago->monto_total, 2) }}
                        </td>

                        {{-- Abono realizado en este pago --}}
                        <td class="px-6 py-4 text-right text-green-700 font-bold">
                            S/ {{ number_format($pago->abono, 2) }}
                        </td>

                        {{-- Saldo de deuda (dato registrado) --}}
                        <td class="px-6 py-4 text-right text-purple-700 font-bold">
                            S/ {{ number_format($pago->saldo_deuda, 2) }}
                        </td>

                        {{-- Fecha de pago --}}
                        <td class="px-6 py-4 text-gray-700">
                            {{ \Carbon\Carbon::parse($pago->fecha)->format('d/m/Y') }}
                        </td>

                        {{-- Método de pago --}}
                        <td class="px-6 py-4 text-gray-700">{{ ucfirst($pago->metodo) }}</td>

                        {{-- Estado del pago --}}
                        <td class="px-6 py-4 text-center">
                            @if ($pago->estado === 'completado')
                                <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700 font-semibold">
                                    Completado
                                </span>
                            @else
                                <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700 font-semibold">
                                    Pendiente
                                </span>
                            @endif
                        </td>

                        {{-- Acciones --}}
                        <td class="px-6 py-4 flex justify-center gap-2">
                            <a href="{{ route('admin.pagos.show', $pago) }}" 
                               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                Ver
                            </a>
                            <a href="{{ route('admin.pagos.edit', $pago) }}" 
                               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                Editar
                            </a>
                            <form action="{{ route('admin.pagos.destroy', $pago) }}" method="POST" 
                                  onsubmit="return confirm('¿Eliminar este pago?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    Borrar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-6 text-gray-500">
                            No hay pagos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
