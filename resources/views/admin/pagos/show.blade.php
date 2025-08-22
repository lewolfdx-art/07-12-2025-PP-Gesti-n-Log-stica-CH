@extends('layouts.admin')

@section('title', 'Detalle del Pago')

@section('content')
<div class="mt-8 flex justify-between">
    <!-- Botón Volver -->
    <a href="{{ route('admin.pagos.index') }}" 
       class="bg-red-700 text-white px-6 py-2 rounded shadow flex items-center gap-2">
        <i class="bi bi-arrow-left-circle"></i> Volver
    </a>

    <!-- Botón Imprimir Boleta -->
    <a href="{{ route('admin.pagos.boleta', $pago) }}" 
       class="bg-blue-700 text-white px-6 py-2 rounded shadow flex items-center gap-2"
       target="_blank">
        <i class="bi bi-printer"></i> Imprimir Boleta
    </a>
</div>

<!-- Contenedor principal -->
<div class="max-w-lg mx-auto bg-white shadow-lg rounded-lg p-8 mt-8">
    <!-- Título -->
    <h2 class="text-3xl font-bold text-[#002366] mb-6 flex items-center gap-3">
        <i class="bi bi-receipt text-[#b40000] text-4xl"></i> Detalle del Pago
    </h2>

    <!-- Información del Pago -->
    <div class="space-y-4 text-gray-700 text-lg">
        <p>
            <span class="font-semibold text-[#b40000]">Cliente:</span> 
            {{ $pago->cliente->nombre }}
        </p>

        <p>
            <span class="font-semibold text-[#b40000]">Monto Total:</span> 
            S/. {{ number_format($pago->monto_total, 2) }}
        </p>

        <p>
            <span class="font-semibold text-[#b40000]">Abono:</span> 
            S/. {{ number_format($pago->abono, 2) }}
        </p>

        <p>
            <span class="font-semibold text-[#b40000]">Saldo de Deuda:</span> 
            S/. {{ number_format($pago->saldo_deuda, 2) }}
        </p>

        <p>
            <span class="font-semibold text-[#b40000]">Fecha:</span> 
            {{ $pago->fecha ?? $pago->created_at->format('d/m/Y') }}
        </p>

        <p>
            <span class="font-semibold text-[#b40000]">Método:</span> 
            {{ $pago->metodo }}
        </p>

        <p>
            <span class="font-semibold text-[#b40000]">Estado:</span> 
            @if($pago->estado === 'completado')
                <span class="text-green-600 font-semibold">Completado</span>
            @else
                <span class="text-yellow-600 font-semibold">Pendiente</span>
            @endif
        </p>
    </div>

    
    <!-- Botón Volver -->
    <div class="mt-8 flex justify-end">
        <a href="{{ route('admin.pagos.index') }}" 
           class="bg-red-700 text-white px-6 py-2 rounded shadow flex items-center gap-2">
            <i class="bi bi-arrow-left-circle"></i> Volver
        </a>
    </div>
</div>
@endsection
