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
            <select name="cliente_id" id="cliente_id" class="w-full border border-gray-300 rounded px-4 py-2" required>
                <option value="">-- Selecciona un cliente --</option>
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
                @endforeach
            </select>
        </div>

        {{-- Deuda (opcional) --}}
        <div>
            <label for="deuda_id" class="block font-semibold text-gray-700 mb-1">Asociar a Deuda (opcional)</label>
            <select name="deuda_id" id="deuda_id" class="w-full border border-gray-300 rounded px-4 py-2">
                <option value="">-- Sin deuda asociada --</option>
                @foreach ($deudas as $deuda)
                    <option value="{{ $deuda->id }}">
                        [{{ $deuda->cliente->nombre }}] S/ {{ number_format($deuda->monto, 2) }} - {{ $deuda->estado }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Monto total --}}
        <div>
            <label for="monto_total" class="block font-semibold text-gray-700 mb-1">Monto (S/.)</label>
            <input type="number" name="monto_total" id="monto_total" step="0.01" class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Abono --}}
        <div>
            <label for="abono" class="block font-semibold text-gray-700 mb-1">Abono (S/.)</label>
            <input type="number" name="abono" id="abono" step="0.01" class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Fecha --}}
        <div>
            <label for="fecha" class="block font-semibold text-gray-700 mb-1">Fecha de Pago</label>
            <input type="date" name="fecha" id="fecha" class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Selección principal: categoría de método --}}
        <div class="mb-5">
            <label for="categoria_pago" class="block font-semibold text-gray-700 mb-1">Método de Pago</label>

            <select name="categoria_pago" id="categoria_pago"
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

        {{-- Segundo select: opciones específicas (se muestra según la categoría) --}}
        <div id="submetodo_wrapper" class="mb-5 hidden">
            <label for="metodo" class="block font-semibold text-gray-700 mb-1">Seleccione detalle</label>

            <select name="metodo" id="metodo"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none"
                    required>
                {{-- Las opciones se llenan dinámicamente con JS --}}
            </select>
        </div>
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

                    // Limpiar opciones anteriores
                    metodoSelect.innerHTML = "";

                    if (opciones[categoria]) {
                        // Mostrar el segundo select
                        wrapper.classList.remove('hidden');

                        // Agregar opciones nuevas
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


        {{-- Estado del pago --}}
        <div>
            <label for="estado" class="block font-semibold text-gray-700 mb-1">Estado del Pago</label>
            <select name="estado" id="estado" class="w-full border border-gray-300 rounded px-4 py-2" required>
                <option value="completado">Completado</option>
                <option value="pendiente">Pendiente</option>
            </select>
        </div>

        {{-- Botones --}}
        <div class="flex gap-4 pt-4">
            <button type="submit" class="bg-green-700 text-white px-6 py-2 rounded hover:bg-green-800 transition">
                <i class="bi bi-check-circle"></i> Guardar
            </button>
            <a href="{{ route('admin.pagos.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 transition">
                <i class="bi bi-arrow-left-circle"></i> Ver Pagos
            </a>
        </div>
    </form>
</div>
@endsection
