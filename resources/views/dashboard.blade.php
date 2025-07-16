@extends('layouts.app')

@section('title', 'Panel de Inicio')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold text-[#002366] mb-8 flex items-center gap-3">
        <i class="bi bi-speedometer2 text-[#b40000] text-4xl"></i>
        Bienvenido al Panel de Control
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Clientes -->
        <a href="{{ route('clientes.index') }}" class="block bg-white rounded-xl shadow-lg hover:shadow-xl transition p-6 border-l-4 border-[#b40000]">
            <h2 class="text-lg font-semibold text-[#002366] mb-2"><i class="bi bi-people-fill me-2"></i> Clientes</h2>
            <p class="text-sm text-gray-600">Gestión de clientes registrados.</p>
        </a>

        <!-- Productos -->
        <a href="{{ route('admin.productos.index') }}" class="block bg-white rounded-xl shadow-lg hover:shadow-xl transition p-6 border-l-4 border-[#b40000]">
            <h2 class="text-lg font-semibold text-[#002366] mb-2"><i class="bi bi-box-seam me-2"></i> Productos</h2>
            <p class="text-sm text-gray-600">Catálogo de productos ofrecidos.</p>
        </a>

        <!-- Pagos -->
        <a href="{{ route('admin.pagos.index') }}" class="block bg-white rounded-xl shadow-lg hover:shadow-xl transition p-6 border-l-4 border-[#b40000]">
            <h2 class="text-lg font-semibold text-[#002366] mb-2"><i class="bi bi-cash-coin me-2"></i> Pagos</h2>
            <p class="text-sm text-gray-600">Historial y registro de pagos.</p>
        </a>

        <!-- Empleados -->
        <a href="{{ route('admin.empleados.index') }}" class="block bg-white rounded-xl shadow-lg hover:shadow-xl transition p-6 border-l-4 border-[#b40000]">
            <h2 class="text-lg font-semibold text-[#002366] mb-2"><i class="bi bi-person-badge me-2"></i> Empleados</h2>
            <p class="text-sm text-gray-600">Lista de personal y administración.</p>
        </a>

        <!-- Vehículos -->
        <a href="{{ route('admin.vehiculos.index') }}" class="block bg-white rounded-xl shadow-lg hover:shadow-xl transition p-6 border-l-4 border-[#b40000]">
            <h2 class="text-lg font-semibold text-[#002366] mb-2"><i class="bi bi-truck-front me-2"></i> Vehículos</h2>
            <p class="text-sm text-gray-600">Gestión de vehículos.</p>
        </a>

        <!-- Estadísticas -->
        <a href="{{ route('admin.estadisticas.index') }}" class="block bg-white rounded-xl shadow-lg hover:shadow-xl transition p-6 border-l-4 border-[#b40000]">
            <h2 class="text-lg font-semibold text-[#002366] mb-2"><i class="bi bi-bar-chart-line-fill me-2"></i> Panel de Estadísticas</h2>
            <p class="text-sm text-gray-600">Resumen visual de indicadores clave.</p>
        </a>
        
        <!-- Producción de Concreto -->
        <a href="{{ route('admin.produccion.index') }}" class="block bg-white rounded-xl shadow-lg hover:shadow-xl transition p-6 border-l-4 border-[#b40000]">
            <h2 class="text-lg font-semibold text-[#002366] mb-2"><i class="bi bi-truck me-2"></i> Producción de Concreto</h2>
            <p class="text-sm text-gray-600">Registro y control del volumen producido.</p>
        </a>
    </div>
</div>
@endsection
