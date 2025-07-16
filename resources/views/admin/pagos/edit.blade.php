@extends('layouts.admin')

@section('title', 'Editar Pago')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-md mt-6">
    <h2 class="text-2xl font-bold text-blue-800 mb-6 flex items-center gap-2">
        <i class="bi bi-pencil-square"></i> Editar Pago
    </h2>

    {{-- Mostrar errores si los hay --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pagos.update', $pago) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Cliente --}}
        <div>
            <label for="cliente_id" class="block font-semibold text-gray-700 mb-1">Cliente</label>
            <select name="cliente_id" id="cliente_id" class="w-full border border-gray-300 rounded px-4 py-2" required>
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ $pago->cliente_id == $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Deuda asociada --}}
        <div>
            <label for="deuda_id" class="block font-semibold text-gray-700 mb-1">Deuda Asociada</label>
            <select name="deuda_id" id="deuda_id" class="w-full border border-gray-300 rounded px-4 py-2" required>
                <option value="">-- Selecciona una deuda --</option>
                @foreach ($deudas as $deuda)
                    <option value="{{ $deuda->id }}" {{ $pago->deuda_id == $deuda->id ? 'selected' : '' }}>
                        {{ $deuda->cliente->nombre }} | S/ {{ number_format($deuda->monto, 2) }} | {{ $deuda->fecha }} ({{ ucfirst($deuda->estado) }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Monto --}}
        <div>
            <label for="monto" class="block font-semibold text-gray-700 mb-1">Monto (S/.)</label>
            <input type="number" name="monto" id="monto" value="{{ old('monto', $pago->monto) }}" step="0.01" class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>
        
        {{-- Monto Total --}}
        <div>
            <label for="monto_total" class="block font-semibold text-gray-700 mb-1">Monto Total</label>
            <input type="number" name="monto_total" id="monto_total"
                value="{{ old('monto_total', $pago->monto_total ?? '') }}" step="0.01"
                class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Abono --}}
        <div>
            <label for="abono" class="block font-semibold text-gray-700 mb-1">Abono</label>
            <input type="number" name="abono" id="abono"
                value="{{ old('abono', $pago->abono ?? '') }}" step="0.01"
                class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Fecha --}}
        <div>
            <label for="fecha" class="block font-semibold text-gray-700 mb-1">Fecha de Pago</label>
            <input type="date" name="fecha" id="fecha" value="{{ old('fecha', $pago->fecha) }}" class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Categoría de método --}}
        <div class="mb-5">
            <label for="categoria_pago" class="block font-semibold text-gray-700 mb-1">Método de Pago</label>
            <select name="categoria_pago" id="categoria_pago"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-[#002366] focus:outline-none"
                    required>
                <option value="" disabled {{ !$pago->categoria_pago ? 'selected' : '' }}>Seleccione un método</option>
                <option value="efectivo" {{ $pago->categoria_pago == 'efectivo' ? 'selected' : '' }}>💵 Efectivo / Contra Entrega</option>
                <option value="deposito" {{ $pago->categoria_pago == 'deposito' ? 'selected' : '' }}>🏦 Depósito / Transferencia Bancaria</option>
                <option value="billetera" {{ $pago->categoria_pago == 'billetera' ? 'selected' : '' }}>📲 Billeteras Digitales</option>
                <option value="tarjeta" {{ $pago->categoria_pago == 'tarjeta' ? 'selected' : '' }}>💳 Tarjeta Crédito/Débito</option>
                <option value="pasarela" {{ $pago->categoria_pago == 'pasarela' ? 'selected' : '' }}>🌐 Pasarela de Pago Online</option>
                <option value="agente" {{ $pago->categoria_pago == 'agente' ? 'selected' : '' }}>💱 Agentes o Cajeros</option>
                <option value="cheque" {{ $pago->categoria_pago == 'cheque' ? 'selected' : '' }}>📧 Cheque / Letra</option>
            </select>
        </div>

        {{-- Detalle del método --}}
        <div id="submetodo_wrapper" class="mb-5 hidden">
            <label for="metodo" class="block font-semibold text-gray-700 mb-1">Seleccione detalle</label>
            <select name="metodo" id="metodo"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none"
                    required>
                {{-- Se llena con JS --}}
            </select>
        </div>

        {{-- Estado --}}
        <div>
            <label for="estado" class="block font-semibold text-gray-700 mb-1">Estado</label>
            <select name="estado" id="estado" class="w-full border border-gray-300 rounded px-4 py-2" required>
                <option value="completado" {{ $pago->estado == 'completado' ? 'selected' : '' }}>Completado</option>
                <option value="pendiente" {{ $pago->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            </select>
        </div>

        {{-- Botones --}}
        <div class="flex gap-4 pt-4">
            <button type="submit" class="bg-blue-700 text-white px-6 py-2 rounded hover:bg-blue-800 transition">
                <i class="bi bi-check-circle"></i> Actualizar
            </button>
            <a href="{{ route('admin.pagos.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 transition">
                <i class="bi bi-arrow-left-circle"></i> Cancelar
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categoriaSelect = document.getElementById('categoria_pago');
        const metodoSelect = document.getElementById('metodo');
        const wrapper = document.getElementById('submetodo_wrapper');

        const opciones = {
            efectivo: ["Efectivo", "Pago contra entrega"],
            deposito: [
                "Depósito - BCP", "Depósito - Interbank", "Depósito - BBVA Perú",
                "Depósito - Scotiabank", "Depósito - Banco de la Nación", "Transferencia Interbancaria"
            ],
            billetera: ["Yape", "Plin", "Tunki", "Agora"],
            tarjeta: ["Visa", "MasterCard", "American Express"],
            pasarela: ["Culqi", "Niubiz", "Izipay", "PayU", "MercadoPago", "Stripe"],
            agente: ["Agente BCP", "Agente Interbank", "Western Union", "KasNet", "FullCarga"],
            cheque: ["Cheque", "Letra de cambio"]
        };

        function cargarOpciones(categoria, metodoActual = null) {
            metodoSelect.innerHTML = "";
            if (opciones[categoria]) {
                wrapper.classList.remove('hidden');
                opciones[categoria].forEach(opcion => {
                    const opt = document.createElement('option');
                    opt.value = opcion;
                    opt.textContent = opcion;
                    if (metodoActual && metodoActual === opcion) {
                        opt.selected = true;
                    }
                    metodoSelect.appendChild(opt);
                });
            } else {
                wrapper.classList.add('hidden');
            }
        }

        // Precarga en edición
        const categoriaActual = "{{ old('categoria_pago', $pago->categoria_pago) }}";
        const metodoActual = "{{ old('metodo', $pago->metodo) }}";
        if (categoriaActual) {
            categoriaSelect.value = categoriaActual;
            cargarOpciones(categoriaActual, metodoActual);
        }

        categoriaSelect.addEventListener('change', function () {
            cargarOpciones(this.value);
        });
    });
</script>
@endpush
