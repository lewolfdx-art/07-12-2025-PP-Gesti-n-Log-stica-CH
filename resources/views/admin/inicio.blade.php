@extends('layouts.admin')

@section('title', 'Inicio Admin')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    {{-- Botón de cerrar sesión --}}
    <div class="flex justify-end mb-6">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-shadow shadow-md hover:shadow-lg">
                <i class="bi bi-box-arrow-right mr-2 text-lg"></i> Cerrar sesión
            </button>
        </form>
    </div>

    <h2 class="text-3xl font-bold text-center mb-10 text-[#002366] flex items-center justify-center gap-3">
        <i class="bi bi-speedometer2 text-[#b40000] text-4xl"></i>
        Panel de Inicio - Concretera Huancayo
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- Recuadro general --}}
        @php
            $cards = [
                ['Clientes', 'clientes.index', 'bi-people-fill', 'Gestión de clientes registrados.'],
                ['Productos', 'admin.productos.index', 'bi-box-seam', 'Catálogo de productos ofrecidos.'],
                ['Pagos', 'admin.pagos.index', 'bi-cash-coin', 'Historial y registro de pagos.'],
                ['Empleados', 'admin.empleados.index', 'bi-person-badge', 'Lista de personal y administración.'],
                ['Deudas', 'admin.deudas.index', 'bi-exclamation-circle', 'Gestión de deudas de clientes.'],
                ['Vehículos', 'admin.vehiculos.index', 'bi-truck-front', 'Control y disponibilidad de unidades.'],
                ['Producción de Concreto', 'admin.produccion.index', 'bi-truck', 'Registro y control del volumen producido.'],
                ['Estadísticas', 'admin.estadisticas.index', 'bi-graph-up', 'Visualización de métricas y rendimiento.'],
            ];
        @endphp

        @foreach ($cards as [$titulo, $ruta, $icono, $descripcion])
            <a href="{{ route($ruta) }}"
               class="block bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl border-l-4 border-[#b40000] hover:scale-[1.02] transition-all duration-200">
                <h4 class="text-lg font-semibold text-[#002366] mb-2 flex items-center gap-2">
                    <i class="bi {{ $icono }} text-xl"></i> {{ $titulo }}
                </h4>
                <p class="text-gray-600 text-sm">{{ $descripcion }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
