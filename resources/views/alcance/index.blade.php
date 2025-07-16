@extends('layouts.admin')

@section('title', 'Cobertura de Servicio')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-broadcast-pin me-2"></i> Cobertura de Servicio
        </h2>
        <div>
            <a href="{{ route('alcance.create') }}" class="btn btn-success me-2">
                <i class="bi bi-plus-circle"></i> Agregar
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                ← MENÚ
            </a>
        </div>
    </div>

    <div id="map" style="height: 500px; border-radius: 10px; overflow: hidden;"></div>
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const map = L.map('map').setView([-12.067, -75.210], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const zonas = @json($zonas);

    zonas.forEach(zona => {
        L.marker([zona.lat, zona.lng])
            .addTo(map)
            .bindPopup(zona.nombre);
    });
</script>
@endsection
