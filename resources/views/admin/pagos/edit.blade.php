@extends('layouts.admin')

@section('title', 'Editar Pago')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-md mt-6">
    <h2 class="text-2xl font-bold text-blue-800 mb-6 flex items-center gap-2">
        <i class="bi bi-pencil-square"></i> Editar Pago
    </h2>

    {{-- ⚠️ Mensajes de error --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 🔙 Botón de volver --}}
    <div class="mb-6">
        <a href="{{ route('admin.pagos.index') }}"
           class="inline-flex items-center px-5 py-2.5 rounded-xl shadow-md text-sm font-semibold bg-gray-600 text-white hover:bg-gray-700">
            <i class="bi bi-arrow-left-circle mr-2"></i> Volver
        </a>
    </div>

    {{-- 📝 Formulario de edición --}}
    <form action="{{ route('admin.pagos.update', $pago->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- 📌 Cliente --}}
        <div class="mb-5">
            <label class="block font-semibold text-gray-700 mb-1">Cliente</label>
            <input type="text" class="w-full border rounded px-4 py-2 bg-gray-100" 
                   value="{{ $pago->cliente->nombre }}" readonly>
            <input type="hidden" name="cliente_id" value="{{ $pago->cliente_id }}">
        </div>

        {{-- 💰 Monto Total --}}
        <div class="mb-5">
            <label class="block font-semibold text-gray-700 mb-1">Monto Total de la Deuda</label>
            <input type="text" class="w-full border rounded px-4 py-2 bg-gray-100" 
                   value="S/ {{ number_format($pago->monto_total, 2) }}" readonly>
        </div>

        {{-- 📜 Historial de Abonos --}}
        <div class="mb-5">
            <label class="block font-semibold text-gray-700 mb-2">Historial de Abonos</label>
            <div class="border rounded-lg bg-gray-50 p-3">
                @if($pago->historial_abonos && count($pago->historial_abonos) > 0)
                    <ul class="list-disc pl-5 text-gray-700">
                        @foreach($pago->historial_abonos as $abono)
                            <li><strong>S/ {{ number_format($abono->monto, 2) }}</strong> - {{ \Carbon\Carbon::parse($abono->fecha)->format('d/m/Y') }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500 italic">No hay abonos registrados aún.</p>
                @endif
            </div>
        </div>

        {{-- 📉 Saldo de Deuda Restante --}}
        <div class="mb-5">
            <label class="block font-semibold text-gray-700 mb-1">Saldo de Deuda Restante</label>
            <input type="text" id="saldo_deuda" class="w-full border rounded px-4 py-2 bg-gray-100"
                   value="{{ number_format($pago->saldo_deuda, 2, '.', '') }}"
                   name="saldo_deuda"
                   readonly>
        </div>

        {{-- ➕ Nuevo abono --}}
        <div class="mb-5">
            <label for="abono" class="block font-semibold text-gray-700 mb-1">Nuevo abono</label>
            <input type="number" name="abono" id="abono" step="0.01" min="0" 
                   class="w-full border border-gray-300 rounded px-4 py-2"
                   placeholder="Ingrese nuevo abono" required>
        </div>

        {{-- 📅 Fecha de pago --}}
        <div class="mb-5">
            <label for="fecha" class="block font-semibold text-gray-700 mb-1">Fecha de Pago</label>
            <input type="date" name="fecha" id="fecha"
                   value="{{ old('fecha', $pago->fecha) }}"
                   class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- 💳 Método de pago --}}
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
                <option value="pasarela" {{ $pago->categoria_pago == 'pasarela' ? 'selected' : '' }}>🌐 Pasarela de Pago</option>
                <option value="agente" {{ $pago->categoria_pago == 'agente' ? 'selected' : '' }}>💱 Agentes / Cajeros</option>
                <option value="cheque" {{ $pago->categoria_pago == 'cheque' ? 'selected' : '' }}>📧 Cheque / Letra</option>
            </select>
        </div>

        {{-- 🔽 Submétodo --}}
        <div id="submetodo_wrapper" class="mb-5 hidden">
            <label for="metodo" class="block font-semibold text-gray-700 mb-1">Detalle del método</label>
            <select name="metodo" id="metodo"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none"
                    required></select>
        </div>

        {{-- 🔄 Estado --}}
        <div class="mb-5">
            <label for="estado" class="block font-semibold text-gray-700 mb-1">Estado</label>
            <select name="estado" id="estado" 
                    class="w-full border border-gray-300 rounded px-4 py-2" required>
                <option value="completado" {{ $pago->estado == 'completado' ? 'selected' : '' }}>Completado</option>
                <option value="pendiente" {{ $pago->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            </select>
        </div>

        {{-- 🔘 Botones --}}
        <div class="flex justify-between mt-8">
            <a href="{{ route('admin.pagos.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded transition duration-300 ease-in-out">
                Cancelar
            </a>
            <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2 rounded transition duration-300 ease-in-out">
                Actualizar Pago
            </button>
        </div>
    </form>
</div>

{{-- 📜 Scripts --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categoriaSelect = document.getElementById('categoria_pago');
        const metodoSelect = document.getElementById('metodo');
        const wrapper = document.getElementById('submetodo_wrapper');

        const opciones = {
            efectivo: ["Efectivo", "Pago contra entrega"],
            deposito: ["Depósito - BCP", "Depósito - Interbank", "Depósito - BBVA Perú", "Depósito - Scotiabank", "Banco de la Nación", "Transferencia Interbancaria"],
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

        // ✅ Cargar automáticamente si ya existe método seleccionado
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
@endsection
