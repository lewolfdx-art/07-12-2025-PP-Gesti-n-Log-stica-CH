@extends('layouts.admin')

@section('title', 'Registrar Nueva Zona')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold text-primary mb-4"><i class="bi bi-geo-alt-fill me-2"></i> Registrar Nueva Zona de Servicio</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('alcance.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre de la zona</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Selecciona una ubicación en el mapa</label>
            <div id="map" style="height: 400px; border-radius: 8px;"></div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="lat" class="form-label">Latitud</label>
                <input type="text" name="lat" id="lat" class="form-control" readonly required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="lng" class="form-label">Longitud</label>
                <input type="text" name="lng" id="lng" class="form-control" readonly required>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Guardar Zona</button>
        <a href="{{ route('alcance.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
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
</script>
@endsection
