@extends('layouts.admin')

@section('title', 'Listado de Pagos')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Pagos Registrados</h2>

    <a href="{{ route('admin.pagos.create') }}"
       class="mb-6 inline-block bg-[#b40000] text-white px-5 py-2 rounded shadow hover:bg-red-700">
        + Registrar Pago
    </a>

    @if ($pagos->isEmpty())
        <p class="text-center text-gray-600">No hay pagos registrados.</p>
    @else
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left">Cliente</th>
                        <th class="px-4 py-2 text-left">Monto (S/)</th>
                        <th class="px-4 py-2 text-left">Método</th>
                        <th class="px-4 py-2 text-left">Fecha</th>
                        <th class="px-4 py-2 text-left">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-800">
                    @foreach ($pagos as $pago)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $pago->cliente->nombre ?? '—' }}</td>
                            <td class="px-4 py-2">S/ {{ number_format($pago->monto, 2) }}</td>
                            <td class="px-4 py-2">{{ $pago->metodo }}</td>
                            <td class="px-4 py-2">{{ $pago->fecha }}</td>
                            <td class="px-4 py-2 flex gap-2">
                                <a href="{{ route('admin.pagos.edit', $pago) }}" class="text-blue-600 hover:underline">Editar</a>
                                <form action="{{ route('admin.pagos.destroy', $pago) }}" method="POST" onsubmit="return confirm('¿Eliminar este pago?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
