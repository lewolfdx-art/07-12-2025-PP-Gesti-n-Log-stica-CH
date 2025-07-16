@extends('layouts.admin')

@section('title', 'Detalle de Deuda')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8 bg-white rounded-xl shadow">
    <h2 class="text-2xl font-bold text-[#002366] mb-6 flex items-center gap-2">
        <i class="bi bi-receipt text-[#b40000]"></i> Detalle de Deuda
    </h2>

    {{-- Información general --}}
    <div class="mb-4">
        <strong class="text-gray-700">Cliente:</strong> {{ $deuda->cliente->nombre }}
    </div>

    <div class="mb-4">
        <strong class="text-gray-700">Monto (S/):</strong> {{ number_format($deuda->monto, 2) }}
    </div>

    <div class="mb-4">
        <strong class="text-gray-700">Fecha:</strong> {{ $deuda->fecha }}
    </div>

    <div class="mb-4">
        <strong class="text-gray-700">Estado:</strong> {{ ucfirst($deuda->estado) }}
    </div>

    <div class="mb-4">
        <strong class="text-gray-700">Observaciones:</strong> {{ $deuda->observaciones ?? '—' }}
    </div>

    {{-- Resumen de Pagos --}}
    @php
        $abonado = $deuda->monto_abonado;
        $saldo = $deuda->monto_restante;
        $excedente = $deuda->excedente_pagado;
        $estadoCalculado = $saldo <= 0 ? 'Pagado' : ($abonado > 0 ? 'Abonado' : 'Pendiente');
    @endphp

    <div class="mb-6 bg-gray-100 p-4 rounded-lg border border-gray-300">
        <h3 class="text-lg font-bold text-[#002366] mb-2 flex items-center gap-2">
            <i class="bi bi-clipboard-data text-[#b40000]"></i> Resumen de Pagos
        </h3>
        <ul class="text-sm text-gray-800 space-y-1">
            <li><strong>Total Deuda:</strong> S/ {{ number_format($deuda->monto, 2) }}</li>
            <li><strong>Abonado:</strong> <span class="text-green-700">S/ {{ number_format($abonado, 2) }}</span></li>
            <li><strong>Saldo Pendiente:</strong> <span class="text-red-600">S/ {{ number_format($saldo, 2) }}</span></li>

            @if($excedente > 0)
                <li><strong>Excedente Pagado:</strong> 
                    <span class="text-blue-600">S/ {{ number_format($excedente, 2) }}</span>
                </li>
            @endif

            <li><strong>Estado Calculado:</strong>
                @if($estadoCalculado === 'Pagado')
                    <span class="text-green-600 font-semibold">Pagado</span>
                @elseif($estadoCalculado === 'Abonado')
                    <span class="text-yellow-600 font-semibold">Abonado</span>
                @else
                    <span class="text-red-600 font-semibold">Pendiente</span>
                @endif
            </li>
        </ul>
    </div>

    {{-- Botón Volver corregido --}}
    <div class="mt-6 text-end">
        <a href="{{ route('admin.deudas.index') }}"
           class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
            <i class="bi bi-arrow-left-circle me-2"></i> Volver
        </a>
    </div>
</div>

{{-- Sección de pagos asociados --}}
@if ($deuda->pagos->count())
    <div class="max-w-xl mx-auto mt-8 px-6 py-6 bg-gray-100 rounded-lg shadow">
        <h3 class="text-lg font-bold text-[#002366] mb-4 flex items-center gap-2">
            <i class="bi bi-cash-coin text-green-600"></i> Pagos Realizados
        </h3>

        <ul class="divide-y divide-gray-300">
            @foreach ($deuda->pagos as $pago)
                <li class="py-2">
                    <div class="flex justify-between">
                        <div>
                            <strong class="text-gray-700">Monto:</strong> S/ {{ number_format($pago->monto, 2) }}<br>
                            <strong class="text-gray-700">Fecha:</strong> {{ $pago->fecha }}<br>
                            <strong class="text-gray-700">Método:</strong> {{ $pago->metodo ?? '—' }}
                        </div>
                        <div class="text-sm text-gray-600 italic">
                            Estado: 
                            @if($pago->estado === 'completado')
                                <span class="text-green-700">Completado</span>
                            @else
                                <span class="text-yellow-700">Pendiente</span>
                            @endif
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
@else
    <div class="max-w-xl mx-auto mt-8 px-6 py-4 bg-yellow-50 text-yellow-800 rounded-lg shadow">
        <i class="bi bi-exclamation-circle me-2"></i> Esta deuda aún no tiene pagos registrados.
    </div>
@endif
@endsection
