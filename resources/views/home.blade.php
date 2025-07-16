@extends('layouts.app')

@section('title', 'Panel - Concretera Huancayo')

@section('content')
    <h2 class="text-2xl font-bold text-[#002366] mb-4">Panel de control</h2>

    <p class="text-gray-700">
        Bienvenido al sistema de gestión interna. Desde aquí puedes acceder a módulos como Clientes, Pagos, Productos, Estadísticas y más.
    </p>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ url('/clientes') }}" class="bg-[#b40000] text-white text-center p-4 rounded hover:bg-red-800 transition">
            Gestión de Clientes
        </a>
        <a href="{{ url('/pagos') }}" class="bg-[#002366] text-white text-center p-4 rounded hover:bg-blue-900 transition">
            Pagos y Deudas
        </a>
        <a href="{{ url('/productos') }}" class="bg-gray-800 text-white text-center p-4 rounded hover:bg-gray-700 transition">
            Productos y Servicios
        </a>
    </div>
@endsection
