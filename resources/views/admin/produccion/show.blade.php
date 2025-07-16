@extends('layouts.admin')

@section('title', 'Detalle de Producción')

@section('content')
<div class="container max-w-xl mx-auto py-5">
    <h2 class="text-2xl font-bold text-[#002366] mb-4 flex items-center gap-2">
        <i class="bi bi-eye"></i> Detalle de Producción
    </h2>

    <div class="bg-white p-6 rounded-lg shadow space-y-4">
        <p><strong>ID:</strong> {{ $produccion->id }}</p>
        <p><strong>Fecha:</strong> {{ $produccion->fecha }}</p>
        <p><strong>Volumen (m³):</strong> {{ number_format($produccion->volumen_m3, 2) }}</p>
        <p><strong>Observaciones:</strong> {{ $produccion->observaciones ?? '—' }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.produccion.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver a la lista
        </a>
    </div>
</div>
@endsection
