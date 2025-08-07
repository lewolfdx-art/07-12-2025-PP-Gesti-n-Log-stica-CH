@extends('layouts.admin')

@section('title', 'Detalles del Vehículo')

@section('content')
<div class="bg-white p-8 rounded-4 shadow-sm border">
    {{-- 🔝 Título principal --}}
    <h2 class="fs-3 fw-bold text-danger mb-4 d-flex align-items-center gap-2">
        <i class="bi bi-truck-front-fill text-primary"></i> Detalles del Vehículo
    </h2>

    {{-- 📋 Datos del Vehículo --}}
    <div class="mb-3">
        <strong class="text-primary text-uppercase">Placa:</strong>
        <span class="ms-2 fs-5">{{ $vehiculo->placa }}</span>
    </div>

    <div class="mb-3">
        <strong class="text-primary text-uppercase">Tipo:</strong>
        <span class="ms-2 fs-5">{{ $vehiculo->tipo }}</span>
    </div>

    <div class="mb-3">
        <strong class="text-primary text-uppercase">Marca:</strong>
        <span class="ms-2 fs-5">{{ $vehiculo->marca }}</span>
    </div>

    <div class="mb-3">
        <strong class="text-primary text-uppercase">Estado:</strong>
        @switch($vehiculo->estado)
            @case('disponible')
                <span class="badge bg-success ms-2 px-3 py-2 fs-6">Disponible</span>
                @break
            @case('proceso de vaciado en curso')
                <span class="badge bg-warning text-dark ms-2 px-3 py-2 fs-6">Vaciado en Curso</span>
                @break
            @case('en mantenimiento')
                <span class="badge bg-danger ms-2 px-3 py-2 fs-6">En Mantenimiento</span>
                @break
            @default
                <span class="badge bg-secondary ms-2 px-3 py-2 fs-6">{{ ucfirst($vehiculo->estado) }}</span>
        @endswitch
    </div>

    {{-- 🛠 Campos de mantenimiento (si aplica) --}}
    @if($vehiculo->estado === 'en mantenimiento')
        <div class="mt-4 p-4 bg-light rounded-3 border">
            <h5 class="text-danger fw-bold mb-3">
                <i class="bi bi-tools me-2"></i> Detalles de Mantenimiento
            </h5>
            <p><strong>Tipo de Falla:</strong> {{ $vehiculo->tipo_falla ?? 'No especificado' }}</p>
            <p><strong>Parte del Vehículo:</strong> {{ $vehiculo->parte_vehiculo ?? 'No especificado' }}</p>
            <p><strong>Descripción:</strong> {{ $vehiculo->descripcion_falla ?? 'Sin descripción' }}</p>
        </div>
    @endif

    <div class="mt-5 d-flex justify-content-start">
        <a href="{{ route('admin.vehiculos.index') }}"
           class="btn text-white px-4 py-2 fs-5 rounded-3 shadow-sm"
           style="background-color: #002366; margin-right: 20px;">
            <i class="bi bi-arrow-left-circle me-2"></i> Volver
        </a>
    
        <a href="{{ route('admin.vehiculos.edit', $vehiculo) }}"
           class="btn text-white px-4 py-2 fs-5 rounded-3 shadow-sm"
           style="background-color: #b40000;">
            <i class="bi bi-pencil-square me-2"></i> Editar
        </a>
    </div>
                
@endsection
