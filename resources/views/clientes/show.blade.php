@extends('layouts.admin')

@section('title', 'Detalle Cliente')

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
<div class="max-w-6xl mx-auto bg-[#f4f4f4] shadow-md rounded-xl p-10">

    {{-- 🏷️ Título --}}
    <h2 class="text-2xl font-extrabold text-[#002366] flex items-center gap-2 mb-6">
        <i class="bi bi-person-lines-fill text-[#b40000] text-3xl"></i> Detalle del Cliente
    </h2>

    {{-- 📦 Información principal --}}
    <div class="bg-white rounded-xl shadow p-8 space-y-6">

        {{-- 🔹 Datos generales --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="font-semibold text-gray-700">Nombre:</label>
                <div class="text-lg text-gray-800">{{ $cliente->nombre }}</div>
            </div>

            <div>
                <label class="font-semibold text-gray-700">DNI:</label>
                <div class="text-lg text-gray-800">{{ $cliente->dni }}</div>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Dirección:</label>
                <div class="text-lg text-gray-800">{{ $cliente->direccion }}</div>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Teléfono:</label>
                <div class="text-lg text-gray-800">{{ $cliente->telefono ?? '—' }}</div>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Correo Electrónico:</label>
                <div class="text-lg text-gray-800">{{ $cliente->email ?? '—' }}</div>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Estado:</label>
                <div>
                    @if ($cliente->estado === 'activo')
                        <span class="px-3 py-1 bg-green-600 text-white rounded-full text-sm">Activo</span>
                    @else
                        <span class="px-3 py-1 bg-red-600 text-white rounded-full text-sm">Inactivo</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- 💰 Monto de Deuda --}}
        <div>
            <label class="font-semibold text-gray-700">Monto de Deuda:</label>
            <div class="text-lg text-red-700 font-bold">
                S/ {{ number_format($cliente->monto_deuda ?? 0, 2) }}
            </div>
        </div>
    </div>

    {{-- 🌎 Ubicación en el mapa --}}
    <div class="mt-6">
        <label class="font-semibold text-gray-700">Ubicación del Cliente:</label>
        <div class="text-sm text-gray-800 mb-2">
            Latitud: {{ $cliente->lat }} <br>
            Longitud: {{ $cliente->lng }}
        </div>
        <div id="map" style="height: 400px; border-radius: 10px; overflow: hidden;"></div>
    </div>

    {{-- 📦 Pedidos del Cliente --}}
    @if ($cliente->pedidos && $cliente->pedidos->count() > 0)
        <div class="mt-8 bg-gray-50 rounded-lg shadow-inner p-4">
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
        <p class="text-gray-600 mt-8">Este cliente aún no tiene pedidos registrados.</p>
    @endif

    {{-- 🔘 Botones --}}
    <div class="flex justify-end gap-3 mt-6">
        <a href="{{ route('clientes.index') }}" class="px-6 py-2 bg-gray-600 text-white font-bold rounded shadow hover:bg-gray-700 transition">
            <i class="bi bi-arrow-left-circle"></i> Volver
        </a>

        <a href="{{ route('clientes.edit', $cliente->id) }}" class="px-6 py-2 bg-blue-700 text-white font-bold rounded shadow hover:bg-blue-800 transition">
            <i class="bi bi-pencil-fill"></i> Editar
        </a>

        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este cliente?')">
            @csrf
            @method('DELETE')
            <button type="submit" 
                class="inline-flex items-center px-6 py-2 bg-red-600 text-white font-bold rounded shadow hover:bg-red-700 transition">
                <i class="bi bi-trash me-1"></i> Eliminar
            </button>
        </form>
    </div>

</div>
@endsection

@push('scripts')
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

        setTimeout(() => map.invalidateSize(), 300);
    });
</script>
@endpush
