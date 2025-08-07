@extends('layouts.admin')

@section('title', 'Registrar Pago')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-md mt-6">
    <h2 class="text-2xl font-bold text-green-800 mb-6 flex items-center gap-2">
        <i class="bi bi-cash"></i> Registrar Pago Manual
    </h2>

    {{-- Mostrar errores de validación --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <strong>Errores:</strong>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Botón Volver al Panel --}}
    <div class="mb-6">
        <a href="{{ route('admin.inicio') }}"
           style="background-color: #b40000 !important; color: white !important"
           class="inline-flex items-center px-5 py-2.5 rounded-xl shadow-md text-sm font-semibold">
            <i class="bi bi-arrow-left-circle mr-2"></i> Volver al Panel
        </a>
    </div>

    <form action="{{ route('admin.pagos.store') }}" method="POST" class="space-y-5">
        @csrf

        {{-- Cliente --}}
        <div>
            <label for="cliente_id" class="block font-semibold text-gray-700 mb-1">Cliente</label>
            <select name="cliente_id" id="cliente_id" 
                    class="w-full border border-gray-300 rounded px-4 py-2" required>
                <option value="">-- Selecciona un cliente --</option>
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}" 
                            data-deuda="{{ $cliente->monto_deuda }}">
                        {{ $cliente->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- 💰 Monto Deuda del Cliente (solo lectura) --}}
        <div class="mb-4">
            <label for="monto_deuda_cliente" class="block font-semibold">Monto Deuda (S/)</label>
            <input type="text" id="monto_deuda_cliente" 
                   class="w-full border rounded p-2 bg-gray-100" readonly>
        </div>

        {{-- 📌 Campo oculto para enviar snapshot de deuda --}}
        <input type="hidden" name="monto_deuda_referencia" id="monto_deuda_referencia">

        {{-- Abono --}}
        <div>
            <label for="abono" class="block font-semibold text-gray-700 mb-1">Abono (S/.)</label>
            <input type="number" name="abono" id="abono" step="0.01" 
                   class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Fecha --}}
        <div>
            <label for="fecha" class="block font-semibold text-gray-700 mb-1">Fecha de Pago</label>
            <input type="date" name="fecha" id="fecha" 
                   class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Selección de categoría --}}
        <div class="mb-5">
            <label for="categoria_pago" class="block font-semibold text-gray-700 mb-1">Método de Pago</label>
            <select id="categoria_pago"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-[#002366] focus:outline-none"
                    required>
                <option value="" disabled selected>Seleccione un método</option>
                <option value="efectivo">💵 Efectivo / Contra Entrega</option>
                <option value="deposito">🏦 Depósito / Transferencia Bancaria</option>
                <option value="billetera">📲 Billeteras Digitales</option>
                <option value="tarjeta">💳 Tarjeta Crédito/Débito</option>
                <option value="pasarela">🌐 Pasarela de Pago Online</option>
                <option value="agente">💱 Agentes o Cajeros</option>
                <option value="cheque">📧 Cheque / Letra</option>
            </select>
        </div>

        {{-- Segundo select: método final (se guarda en la BD) --}}
        <div id="submetodo_wrapper" class="mb-5 hidden">
            <label for="metodo" class="block font-semibold text-gray-700 mb-1">Seleccione detalle</label>
            <select name="metodo" id="metodo"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none"
                    required>
                {{-- Opciones agregadas por JS --}}
            </select>
        </div>

        {{-- Estado del pago --}}
        <div>
            <label for="estado" class="block font-semibold text-gray-700 mb-1">Estado del Pago</label>
            <select name="estado" id="estado" 
                    class="w-full border border-gray-300 rounded px-4 py-2" required>
                <option value="completado">Completado</option>
                <option value="pendiente">Pendiente</option>
            </select>
        </div>

        {{-- Botones --}}
        <div class="flex gap-4 pt-4">
            <button type="submit" class="bg-green-700 text-white px-6 py-2 rounded hover:bg-green-800 transition">
                <i class="bi bi-check-circle"></i> Guardar
            </button>
            <a href="{{ route('admin.pagos.index') }}" 
               class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 transition">
                <i class="bi bi-arrow-left-circle"></i> Ver Pagos
            </a>
        </div>
    </form>
</div>
@endsection

{{-- SCRIPT para actualizar deuda visual y el snapshot oculto --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectCliente = document.getElementById('cliente_id');
        const deudaInput = document.getElementById('monto_deuda_cliente');
        const deudaHidden = document.getElementById('monto_deuda_referencia');

        selectCliente.addEventListener('change', function () {
            const deuda = this.options[this.selectedIndex].getAttribute('data-deuda') || 0;
            deudaInput.value = parseFloat(deuda).toFixed(2);
            deudaHidden.value = parseFloat(deuda).toFixed(2); // Guardamos snapshot en campo oculto
        });
    });
</script>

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

        categoriaSelect.addEventListener('change', function () {
            const categoria = this.value;
            metodoSelect.innerHTML = "";
            if (opciones[categoria]) {
                wrapper.classList.remove('hidden');
                opciones[categoria].forEach(function (opcion) {
                    const opt = document.createElement('option');
                    opt.value = opcion;
                    opt.textContent = opcion;
                    metodoSelect.appendChild(opt);
                });
            } else {
                wrapper.classList.add('hidden');
            }
        });
    });
</script>
@endpush
