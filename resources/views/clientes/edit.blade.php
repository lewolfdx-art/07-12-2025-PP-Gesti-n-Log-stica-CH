@extends('layouts.admin')

@section('title', 'Editar Cliente')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .btn-cliente {
        background-color: #b40000 !important;
        color: #fff !important;
        padding: 0.625rem 1.5rem;
        font-weight: bold;
        border-radius: 0.5rem;
        border-left: 4px solid #b40000;
        transition: all 0.3s ease-in-out;
    }
    .btn-cliente:hover {
        background-color: #8a0000 !important;
    }
</style>
@endpush

@section('content')
<div class="container py-6 max-w-3xl mx-auto bg-white rounded-lg shadow-lg px-8">

    <h2 class="text-2xl font-extrabold text-[#002366] flex items-center gap-2 mb-6">
        <i class="bi bi-pencil-square text-[#b40000] text-3xl"></i> Editar Cliente
    </h2>

    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" class="space-y-10">
        @csrf
        @method('PUT')

        <!-- ✅ GRID PRINCIPAL DE 2 COLUMNAS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <!-- 🌟 COLUMNA 1: Datos del Cliente -->
            <div class="space-y-6 px-2">
                <h3 class="text-lg font-bold text-[#002366] mb-4">Datos del Cliente</h3>

                <!-- Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-1">Nombre completo *</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
                </div>

                <!-- DNI -->
                <div>
                    <label for="dni" class="block text-sm font-semibold text-gray-700 mb-1">DNI *</label>
                    <input type="text" name="dni" id="dni" maxlength="8" pattern="[0-9]{8}" 
                        value="{{ old('dni', $cliente->dni) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none" required>
                </div>

                <!-- Dirección -->
                <div>
                    <label for="direccion" class="block text-sm font-semibold text-gray-700 mb-1">Dirección *</label>
                    <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $cliente->direccion) }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
                </div>

                <!-- Teléfono -->
                <div>
                    <label for="telefono" class="block text-sm font-semibold text-gray-700 mb-1">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" maxlength="9" pattern="[0-9]{9}" 
                        value="{{ old('telefono', $cliente->telefono) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
                </div>

                {{-- Campo dividido de Email --}}
                <div class="mb-5 flex gap-2">
                    <input type="text" name="email_user" id="email_user"
                        value="{{ old('email_user', explode('@', $cliente->email)[0]) }}"
                        placeholder="nombre.usuario"
                        class="w-1/2 px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 transition" />

                    <select name="email_domain" id="email_domain"
                            class="w-1/2 px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-600 focus:outline-none">
                        @php
                            $currentDomain = '@' . explode('@', $cliente->email)[1];
                        @endphp
                        <option value="@gmail.com">gmail.com — Google</option>
                        <option value="@hotmail.com">hotmail.com — Microsoft (antiguo Outlook)</option>
                        <option value="@outlook.com">outlook.com — Outlook</option>
                        <option value="@live.com">live.com — Microsoft</option>
                        <option value="@yahoo.com">yahoo.com — Yahoo</option>
                        <option value="@yahoo.es">yahoo.es — Yahoo España</option>
                        <option value="@icloud.com">icloud.com — Apple</option>
                        <option value="@me.com">me.com — Apple (anterior)</option>
                        <option value="@msn.com">msn.com — MSN</option>
                        <option value="@aol.com">aol.com — AOL</option>
                        <option value="@protonmail.com">protonmail.com — ProtonMail</option>
                        <option value="@zoho.com">zoho.com — Zoho</option>
                        <option value="@gmx.com">gmx.com — GMX</option>
                        <option value="@mail.com">mail.com — Mail.com</option>
                        <option value="@yandex.com">yandex.com — Yandex</option>
                        <option value="@tutanota.com">tutanota.com — Tutanota</option>
                        {{-- Agrega más opciones según lo necesites --}}
                    </select>
                </div>


                <!-- Estado -->
                <div>
                    <label for="estado" class="block text-sm font-semibold text-gray-700 mb-1">Estado *</label>
                    <select id="estado" name="estado" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
                        <option value="activo" {{ old('estado', $cliente->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="inactivo" {{ old('estado', $cliente->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>

                <!-- 🗺 Mapa -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ubicación en el Mapa</label>
                    <div id="map"
                        style="height: 400px; width: 100%; border-radius: 10px; overflow: hidden; position: relative; z-index: 0;">
                    </div>
                </div>

                <!-- 📍 Coordenadas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="lat" class="block text-sm font-semibold text-gray-700 mb-1">Latitud</label>
                        <input type="text" id="lat" name="lat" value="{{ old('lat', $cliente->lat) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none"
                            readonly required>
                    </div>
                    <div>
                        <label for="lng" class="block text-sm font-semibold text-gray-700 mb-1">Longitud</label>
                        <input type="text" id="lng" name="lng" value="{{ old('lng', $cliente->lng) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none"
                            readonly required>
                    </div>
                </div>
            </div>

            <!-- 🌟 COLUMNA 2: Pedido y Deuda -->
            <div class="space-y-6 px-2">
                <h3 class="text-lg font-bold text-[#002366] mb-4"> Pedido </h3>

                <!-- Pedido -->
                <div>
                    <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-1">Fecha de entrega</label>
                    <input type="date" id="fecha" name="fecha" 
                        value="{{ old('fecha', $cliente->fecha) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                </div>

                <!-- Volumen -->
                <div>
                    <label for="metros_cubicos" class="block text-sm font-semibold text-gray-700 mb-1">Volumen (m³)</label>
                    <input type="number" step="0.1" id="metros_cubicos" name="metros_cubicos" 
                        value="{{ old('metros_cubicos', $cliente->metros_cubicos) }}" placeholder="Ej. 5.5"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                </div>

                <!-- Precio por m³ -->
                <div>
                    <label for="precio_m3" class="block text-sm font-semibold text-gray-700 mb-1">Precio por m³ (S/)</label>
                    <select id="precio_m3" name="precio_m3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                        <option value="">-- Seleccione precio --</option>
                        @for ($precio = 290; $precio <= 350; $precio += 10)
                            <option value="{{ $precio }}" {{ old('precio_m3', $cliente->precio_m3) == $precio ? 'selected' : '' }}>
                                {{ $precio }} S/
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label for="tipo_concreto" class="block text-sm font-semibold text-gray-700 mb-1">Tipo de Concreto</label>
                    <select id="tipo_concreto" name="tipo_concreto"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                        <option value="">-- Seleccione tipo de concreto --</option>
                        <option value="Convencional" {{ old('tipo_concreto', $cliente->tipo_concreto) == 'Convencional' ? 'selected' : '' }}>Convencional</option>
                        <option value="Fragua Controlada" {{ old('tipo_concreto', $cliente->tipo_concreto) == 'Fragua Controlada' ? 'selected' : '' }}>Fragua Controlada</option>
                        <option value="Temprana Resistencia" {{ old('tipo_concreto', $cliente->tipo_concreto) == 'Temprana Resistencia' ? 'selected' : '' }}>Temprana Resistencia</option>
                        <option value="Alta Resistencia" {{ old('tipo_concreto', $cliente->tipo_concreto) == 'Alta Resistencia' ? 'selected' : '' }}>Alta Resistencia</option>
                        <option value="Rheoplástico" {{ old('tipo_concreto', $cliente->tipo_concreto) == 'Rheoplástico' ? 'selected' : '' }}>Rheoplástico</option>
                    </select>
                </div>

                <div>
                    <label for="estado_pedido" class="block text-sm font-semibold text-gray-700 mb-1">Estado del Pedido</label>
                    <select id="estado_pedido" name="estado_pedido"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                        <option value="pendiente" {{ old('estado_pedido', $cliente->estado_pedido) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="entregado" {{ old('estado_pedido', $cliente->estado_pedido) == 'entregado' ? 'selected' : '' }}>Entregado</option>
                        <option value="cancelado" {{ old('estado_pedido', $cliente->estado_pedido) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                </div>

                <!-- ✅ Monto de deuda calculado -->
                <div>
                    <label for="monto_deuda" class="block text-sm font-semibold text-gray-700 mb-1">Monto de deuda (S/)</label>
                    <input type="number" step="0.01" id="monto_deuda" name="monto_deuda"
                        value="{{ old('monto_deuda', $cliente->monto_deuda) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100" placeholder="Ej. 500.00" readonly>
                </div>

                <div>
                    <label for="estado_deuda" class="block text-sm font-semibold text-gray-700 mb-1">Estado de la Deuda</label>
                    <select id="estado_deuda" name="estado_deuda"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                        <option value="pendiente" {{ old('estado_deuda', $cliente->estado_deuda) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="abonado" {{ old('estado_deuda', $cliente->estado_deuda) == 'abonado' ? 'selected' : '' }}>Abonado</option>
                        <option value="pagado" {{ old('estado_deuda', $cliente->estado_deuda) == 'pagado' ? 'selected' : '' }}>Pagado</option>
                    </select>
                </div>

                <div>
                    <label for="observaciones_deuda" class="block text-sm font-semibold text-gray-700 mb-1">Observaciones</label>
                    <textarea name="observaciones_deuda" id="observaciones_deuda" rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg">{{ old('observaciones_deuda', $cliente->observaciones_deuda) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex justify-end gap-4 mt-8">
            <a href="{{ route('clientes.index') }}" class="px-6 py-2 bg-gray-600 text-white font-bold rounded shadow hover:bg-gray-700 transition">
                Cancelar
            </a>
            <button type="submit" 
                class="inline-flex items-center px-4 py-2 bg-red-600 text-white font-bold rounded hover:bg-red-700 transition">
                <i class="bi bi-check-circle-fill mr-2"></i> Actualizar Cliente
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 🌎 --- Mapa interactivo para CREATE ---
            const defaultLat = -12.067; // Latitud inicial Huancayo
            const defaultLng = -75.210; // Longitud inicial Huancayo

            const map = L.map('map').setView([defaultLat, defaultLng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let marker;

            // 📌 Al hacer clic en el mapa, se coloca/mueve el marcador
            map.on('click', function (e) {
                const { lat, lng } = e.latlng;
                document.getElementById('lat').value = lat.toFixed(7);
                document.getElementById('lng').value = lng.toFixed(7);

                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng).addTo(map);
                }
            });

            setTimeout(() => {
                map.invalidateSize();
            }, 300);

            // ✅ --- Cálculo del monto ---
            const volumenInput = document.getElementById('metros_cubicos');
            const precioSelect = document.getElementById('precio_m3');
            const montoInput = document.getElementById('monto_deuda');

            function calcularMonto() {
                const volumen = parseFloat(volumenInput?.value) || 0;
                const precio = parseFloat(precioSelect?.value) || 0;
                const total = volumen * precio;
                montoInput.value = total > 0 ? total.toFixed(2) : '';
            }

            if (volumenInput && precioSelect) {
                volumenInput.addEventListener('input', calcularMonto);
                precioSelect.addEventListener('change', calcularMonto);
            }
        });
    </script>
@endpush
