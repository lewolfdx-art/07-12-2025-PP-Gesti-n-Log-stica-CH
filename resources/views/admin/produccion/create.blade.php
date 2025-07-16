@extends('layouts.admin')

@section('title', 'Registrar Producción')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8 bg-white rounded-xl shadow">
    <h2 class="text-2xl font-bold text-[#002366] mb-6 flex items-center gap-2">
        <i class="bi bi-truck text-[#b40000]"></i> Registrar Nueva Producción
    </h2>

    <form action="{{ route('admin.produccion.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Pedido Asociado -->
        <div>
            <label for="pedido_id" class="block text-sm font-semibold text-[#002366] mb-1">
                Pedido Asociado
            </label>
            <select name="pedido_id" id="pedido_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#b40000] focus:border-[#b40000]"
                    required onchange="mostrarClienteSeleccionado(this)">
                    <option value="">Elegir cliente para su pedido</option>
                @foreach ($pedidos as $pedido)
                    <option 
                        value="{{ $pedido->id }}"
                        data-dni="{{ $pedido->cliente->dni }}"
                        data-nombre="{{ $pedido->cliente->nombre }}"
                        {{ old('pedido_id') == $pedido->id ? 'selected' : '' }}>
                        Pedido #{{ $pedido->id }} - DNI: {{ $pedido->cliente->dni }} - {{ $pedido->cliente->nombre }}
                    </option>
                @endforeach
            </select>
            @error('pedido_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror

            <!-- Cliente seleccionado (dinámico) -->
            <div id="info-cliente" class="mt-2 text-sm text-[#002366] font-medium"></div>
        </div>

        <!-- Fecha -->
        <div>
            <label for="fecha" class="block text-sm font-semibold text-[#002366] mb-1">
                Fecha
            </label>
            <input type="date" name="fecha" id="fecha"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#b40000] focus:border-[#b40000]"
                   value="{{ old('fecha') }}" required>
            @error('fecha')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Volumen -->
        <div>
            <label for="volumen_m3" class="block text-sm font-semibold text-[#002366] mb-1">
                Volumen (m³)
            </label>
            <input type="number" step="0.01" name="volumen_m3" id="volumen_m3" min="0.1"
                   placeholder="Ej. 5.25"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#b40000] focus:border-[#b40000]"
                   value="{{ old('volumen_m3') }}" required>
            @error('volumen_m3')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Observaciones -->
        <div>
            <label for="observaciones" class="block text-sm font-semibold text-[#002366] mb-1">
                Observaciones
            </label>
            <textarea name="observaciones" id="observaciones" rows="3"
                      class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#b40000] focus:border-[#b40000]"
                      placeholder="Opcional">{{ old('observaciones') }}</textarea>
        </div>

        <!-- Botones -->
        <div class="flex justify-between items-center mt-8">
            <a href="{{ route('admin.produccion.index') }}"
               class="px-4 py-2 bg-gray-300 text-[#002366] rounded-lg hover:bg-gray-400 transition">
                <i class="bi bi-arrow-left-circle me-1"></i> Cancelar
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                <i class="bi bi-save me-1"></i> Guardar
            </button>
        </div>
    </form>
</div>

<!-- Script para mostrar dinámicamente nombre y DNI -->
<script>
    function mostrarClienteSeleccionado(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];

        const dni = selectedOption.getAttribute('data-dni');
        const nombre = selectedOption.getAttribute('data-nombre');

        const infoDiv = document.getElementById('info-cliente');

        if (dni && nombre) {
            infoDiv.innerHTML = `👤 Cliente seleccionado: <strong>${nombre}</strong> - DNI: <strong>${dni}</strong>`;
        } else {
            infoDiv.innerHTML = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('pedido_id');
        if (select && select.value) {
            mostrarClienteSeleccionado(select);
        }
    });
</script>
@endsection
