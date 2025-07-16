@extends('layouts.admin')

@section('title', 'Detalle Cliente')

@section('content')
<div class="max-w-3xl mx-auto bg-[#f4f4f4] shadow-md rounded-xl p-8">
    <h2 class="text-2xl font-extrabold text-[#002366] flex items-center gap-2 mb-6">
        <i class="bi bi-person-lines-fill text-[#b40000] text-3xl"></i> Detalle del Cliente
    </h2>

    <div class="mb-4">
        <label class="font-semibold text-gray-700">Nombre:</label>
        <div class="text-lg text-gray-800">{{ $cliente->nombre }}</div>
    </div>

    <div class="mb-4">
        <label class="font-semibold text-gray-700">DNI:</label>
        <div class="text-lg text-gray-800">{{ $cliente->dni }}</div>
    </div>

    <div class="mb-4">
        <label class="font-semibold text-gray-700">Dirección:</label>
        <div class="text-lg text-gray-800">{{ $cliente->direccion }}</div>
    </div>

    <div class="mb-4">
        <label class="font-semibold text-gray-700">Correo Electrónico:</label>
        <div class="text-lg text-gray-800">{{ $cliente->email }}</div>
    </div>

    <div class="mb-4">
        <label class="font-semibold text-gray-700">Estado:</label>
        <div>
            @if ($cliente->estado === 'activo')
                <span class="badge bg-success">Activo</span>
            @else
                <span class="badge bg-danger">Inactivo</span>
            @endif
        </div>
    </div>

    <div class="mb-4">
        <label class="font-semibold text-gray-700">Ubicación del Cliente:</label>
        <div class="text-sm text-gray-800 mb-2">
            Latitud: {{ $cliente->lat }} <br>
            Longitud: {{ $cliente->lng }}
        </div>
        <div id="map" style="height: 400px; border-radius: 10px; overflow: hidden;"></div>
    </div>

    {{-- 📦 Pedidos del Cliente --}}
    @if ($cliente->pedidos && $cliente->pedidos->count() > 0)
    <div class="mt-10 bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-[#002366] mb-4">
            <i class="bi bi-receipt text-[#b40000]"></i> Pedidos Registrados
        </h3>

        <table class="w-full table-auto text-sm border">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-2">Fecha de Entrega</th>
                    <th class="px-4 py-2">Volumen (m³)</th>
                    <th class="px-4 py-2">Tipo de Concreto</th>
                    <th class="px-4 py-2">Dirección de Entrega</th>
                    <th class="px-4 py-2">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cliente->pedidos as $pedido)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $pedido->fecha_entrega }}</td>
                        <td class="px-4 py-2">{{ $pedido->volumen_m3 }}</td>
                        <td class="px-4 py-2">{{ $pedido->tipo_concreto }}</td>
                        <td class="px-4 py-2">{{ $pedido->direccion_entrega }}</td>
                        <td class="px-4 py-2 capitalize">{{ $pedido->estado }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <p class="text-gray-600 mt-10">Este cliente aún no tiene pedidos registrados.</p>
    @endif

    <div class="flex justify-end gap-3 mt-6">
        <a href="{{ route('clientes.index') }}" class="btn-gris">
            <i class="bi bi-arrow-left-circle"></i> Volver
        </a>
        <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn-rojo">
            <i class="bi bi-pencil-fill"></i> Editar
        </a>
    </div>
</div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lat = {{ $cliente->lat ?? -12.067 }};
            const lng = {{ $cliente->lng ?? -75.210 }};

            const map = L.map('map', {
                center: [lat, lng],
                zoom: 15,
                zoomControl: false,
                dragging: false,
                scrollWheelZoom: false,
                doubleClickZoom: false,
                boxZoom: false,
                keyboard: false,
                tap: false,
                touchZoom: false
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker([lat, lng])
                .addTo(map)
                .bindPopup("{{ $cliente->nombre }}")
                .openPopup();

            setTimeout(() => {
                map.invalidateSize();
            }, 300);
        });
    </script>
@endpush
