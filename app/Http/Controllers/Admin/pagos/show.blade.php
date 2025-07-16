@extends('layouts.admin')

@section('title', 'Detalle del Pago')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Detalle del Pago</h2>

    <div class="bg-white p-6 rounded shadow max-w-xl space-y-4">
        <p><strong>Cliente:</strong> {{ $pago->cliente->nombre }}</p>
        <p><strong>Monto:</strong> S/ {{ number_format($pago->monto, 2) }}</p>
        <p><strong>Método:</strong> {{ $pago->metodo }}</p>
        <p><strong>Fecha:</strong> {{ $pago->fecha }}</p>

        <a href="{{ route('admin.pagos.index') }}" class="text-blue-600 hover:underline">← Volver al listado</a>
    </div>
@endsection
