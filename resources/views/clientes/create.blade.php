@extends('layouts.admin')

@section('title', 'Nuevo Cliente')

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
<div class="max-w-3xl mx-auto bg-[#f4f4f4] shadow-md rounded-xl p-8">
    <h2 class="text-2xl font-extrabold text-[#002366] flex items-center gap-2 mb-6">
        <i class="bi bi-person-plus-fill text-[#b40000] text-3xl"></i> Registrar Nuevo Cliente
    </h2>

    <form action="{{ route('clientes.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- === DATOS DEL CLIENTE === --}}
        <h3 class="text-lg font-bold text-[#002366]">Datos del Cliente</h3>

        <!-- Nombre -->
        <div>
            <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-1">Nombre completo <span class="text-red-500">*</span></label>
            <input type="text" id="nombre" name="nombre" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
        </div>

        <!-- Dni -->
        <div>
            <label for="dni" class="block text-sm font-semibold text-gray-700 mb-1">DNI <span class="text-red-500">*</span></label>
            <input type="text" name="dni" id="dni" value="{{ old('dni') }}" required maxlength="8" pattern="[0-9]{8}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:outline-none"
                   placeholder="Ingrese DNI del cliente">
        </div>

        <!-- Dirección -->
        <div>
            <label for="direccion" class="block text-sm font-semibold text-gray-700 mb-1">Dirección <span class="text-red-500">*</span></label>
            <input type="text" id="direccion" name="direccion" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
        </div>

        <!-- Teléfono -->
        <div>
            <label for="telefono" class="block text-sm font-semibold text-gray-700 mb-1">Teléfono</label>
            <input type="text" id="telefono" name="telefono"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
        </div>

        <!-- Correo Electrónico -->
        <div>
            <label for="email_username" class="block text-sm font-semibold text-gray-700 mb-1">Correo Electrónico</label>
            <div class="flex gap-2">
                <!-- Parte antes del @ -->
                <input type="text" id="email_username" name="email_username" placeholder="juan.perez"
                    class="w-1/2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">

                <!-- Select del dominio -->
                <select id="email_domain" name="email_domain"
                        class="w-1/2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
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
                </select>
            </div>
        </div>

        <!-- Estado -->
        <div>
            <label for="estado" class="block text-sm font-semibold text-gray-700 mb-1">Estado <span class="text-red-500">*</span></label>
            <select id="estado" name="estado" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
                <option value="activo">Activo</option>
                <option value="inactivo">Inactivo</option>
            </select>
        </div>

        <!-- Mapa -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Ubicación en el Mapa</label>
            <div id="map"
     style="height: 400px; width: 100%; border-radius: 10px; overflow: hidden; position: relative; z-index: 0;">
</div>
        </div>

        <!-- Coordenadas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <label for="lat" class="block text-sm font-semibold text-gray-700 mb-1">Latitud</label>
                <input type="text" id="lat" name="lat"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none"
                       readonly required>
            </div>
            <div>
                <label for="lng" class="block text-sm font-semibold text-gray-700 mb-1">Longitud</label>
                <input type="text" id="lng" name="lng"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none"
                       readonly required>
            </div>
        </div>

        {{-- === DATOS DEL PRIMER PEDIDO === --}}
        <h3 class="text-lg font-bold text-[#002366] mt-10">Registrar Pedido </h3>

        <!-- Fecha de entrega -->
        <div>
            <label for="fecha" class="block text-sm font-semibold text-gray-700 mb-1">Fecha de entrega</label>
            <input type="date" id="fecha" name="fecha"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
        </div>

        <!-- Volumen m³ -->
        <div>
            <label for="metros_cubicos" class="block text-sm font-semibold text-gray-700 mb-1">Volumen (m³)</label>
            <input type="number" step="0.1" min="0.1" id="metros_cubicos" name="metros_cubicos"
                   placeholder="Ej. 5.5"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
        </div>

        <!-- Tipo de Concreto -->
        <div>
            <label for="tipo_concreto" class="block text-sm font-semibold text-gray-700 mb-1">Tipo de Concreto</label>
            <select id="tipo_concreto" name="tipo_concreto"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
                <option value="">-- Seleccione tipo de concreto --</option>
                <option value="Convencional">Convencional</option>
                <option value="Fragua Controlada">Fragua Controlada</option>
                <option value="Temprana Resistencia">Temprana Resistencia</option>
                <option value="Alta Resistencia">Alta Resistencia</option>
                <option value="Rheoplástico">Rheoplástico</option>
                <option value="Lanzado">Lanzado</option>
            </select>
        </div>

        <!-- Estado del Pedido -->
        <div>
            <label for="estado_pedido" class="block text-sm font-semibold text-gray-700 mb-1">Estado del Pedido</label>
            <select id="estado_pedido" name="estado_pedido"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#002366] focus:outline-none">
                <option value="">-- Seleccione estado --</option>
                <option value="pendiente">Pendiente</option>
                <option value="entregado">Entregado</option>
                <option value="cancelado">Cancelado</option>
            </select>
        </div>


        <!-- Botones -->
        <div class="flex items-center justify-end gap-4 mt-8">
            <a href="{{ route('clientes.index') }}"
               class="inline-block px-6 py-2 bg-gray-600 text-white font-bold rounded shadow hover:bg-gray-700 transition">
                Cancelar
            </a>
            <button type="submit" class="btn-cliente">
                <i class="bi bi-check-circle-fill mr-2"></i> Guardar Cliente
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
            const map = L.map('map').setView([-12.067, -75.210], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let marker;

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

            // Forzar recalculo del tamaño del mapa después de que todo se ha renderizado
            setTimeout(() => {
                map.invalidateSize();
            }, 300);
        });
    </script>
@endpush
