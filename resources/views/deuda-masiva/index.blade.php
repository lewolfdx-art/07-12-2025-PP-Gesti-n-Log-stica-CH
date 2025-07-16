@extends('layouts.admin')

@section('title', 'Clientes con Deuda Acumulada')

@section('content')
<div class="container py-5">
    <h2 class="text-2xl font-bold text-danger mb-4">
        <i class="bi bi-exclamation-triangle me-2"></i>Clientes con Deuda Acumulada
    </h2>

    <div class="table-responsive">
        <table class="table table-bordered shadow-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th>Cliente</th>
                    <th>RUC / DNI</th>
                    <th>Deuda Total</th>
                    <th>Último Pago</th>
                    <th>Estado</th>
                    <th>Acciones</th> {{-- ✅ nueva columna --}}
                </tr>
            </thead>
            <tbody>
                @forelse ($clientesDeudores as $cliente)
                    <tr>
                        <td>{{ $cliente->nombre }}</td>
                        <td>{{ $cliente->documento }}</td>
                        <td class="fw-bold text-danger">S/. {{ number_format($cliente->deuda, 2) }}</td>
                        <td>{{ $cliente->ultimo_pago ?? 'Sin registro' }}</td>
                        <td class="{{ $cliente->estado == 'Con Deuda' ? 'text-danger fw-bold' : 'text-success fw-bold' }}">
                            {{ $cliente->estado }}
                        </td>
                        <td>
                            <a href="{{ route('admin.deudas.index', ['cliente' => $cliente->id]) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Ver Deudas
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No hay clientes con deudas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
