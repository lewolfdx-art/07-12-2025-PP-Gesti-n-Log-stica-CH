@extends('layouts.admin')

@section('title', 'Registrar Nuevo Pedido')

@section('content')
<div class="max-w-3xl mx-auto bg-[#f4f4f4] shadow-md rounded-xl p-8">
    <h2 class="text-2xl font-extrabold text-[#002366] flex items-center gap-2 mb-6">
        <i class="bi bi-truck text-[#b40000] text-3xl"></i> Registrar Nuevo Pedido para {{ $cliente->nombre }}
    </h2>

    <form action="{{ route('pedidos.store', $cliente->id) }}" method="POST" class="space-y-6">
        @csrf

        <!-- Fecha -->
        <div>
            <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-1">Fecha de entrega</label>
            <input type="date" id="fecha" name="fecha" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#002366] focus:ring-2 focus:outline-none">
        </div>

        <!-- Metros cúbicos -->
        <div>
            <label for="metros_cubicos" class="block text-sm font-semibold text-gray-700 mb-1">Volumen (m³)</label>
            <input type="number" name="metros_cubicos" step="0.01" min="1" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#002366] focus:ring-2 focus:outline-none">
        </div>

        <!-- Tipo de concreto -->
        <div>
            <label for="tipo_concreto" class="block text-sm font-semibold text-gray-700 mb-1">Tipo de Concreto</label>
            <input type="text" name="tipo_concreto"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#002366] focus:ring-2 focus:outline-none"
                   placeholder="Ejemplo: F'c 210 kg/cm², uso estructural">
        </div>

        <!-- Dirección entrega -->
        <div>
            <label for="direccion_entrega" class="block text-sm font-semibold text-gray-700 mb-1">Dirección de Entrega</label>
            <input type="text" name="direccion_entrega" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#002366] focus:ring-2 focus:outline-none">
        </div>

        <!-- Estado del pedido -->
        <div>
            <label for="estado" class="block text-sm font-semibold text-gray-700 mb-1">Estado del Pedido</label>
            <select name="estado"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#002366] focus:ring-2 focus:outline-none">
                <option value="pendiente">Pendiente</option>
                <option value="entregado">Entregado</option>
                <option value="cancelado">Cancelado</option>
            </select>
        </div>

        <!-- Botones -->
        <div class="flex justify-end gap-4 pt-4">
            <a href="{{ route('pedidos.index', $cliente->id) }}"
               class="inline-block px-6 py-2 bg-gray-600 text-white font-bold rounded shadow hover:bg-gray-700 transition">
                Cancelar
            </a>
            <button type="submit"
                    class="inline-block px-6 py-2 bg-[#b40000] text-white font-bold rounded shadow hover:bg-[#8a0000] transition">
                <i class="bi bi-save2"></i> Guardar Pedido
            </button>
        </div>
    </form>
</div>
@endsection
