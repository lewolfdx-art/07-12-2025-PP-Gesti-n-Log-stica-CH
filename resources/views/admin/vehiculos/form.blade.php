@extends('layouts.admin')

@section('title', isset($vehiculo) ? 'Editar Vehículo' : 'Registrar Nuevo Vehículo')

@section('content')
<div class="bg-white p-8 rounded-4 shadow-sm border">
    <h2 class="fs-3 fw-bold text-danger mb-4 d-flex align-items-center gap-2">
        <i class="bi bi-truck-front-fill text-primary"></i>
        {{ isset($vehiculo) ? 'Editar Vehículo' : 'Registrar Nuevo Vehículo' }}
    </h2>

    <form method="POST" action="{{ isset($vehiculo) ? route('admin.vehiculos.update', $vehiculo) : route('admin.vehiculos.store') }}">
        @csrf
        @if (isset($vehiculo))
            @method('PUT')
        @endif

        {{-- 🏷️ Placa --}}
        <div class="row mb-4">
            <div class="col-md-6 mb-4">
                <label for="placa" class="form-label fw-semibold text-uppercase text-primary">
                    <i class="bi bi-car-front-fill me-2"></i> Placa del Vehículo
                </label>
                <input type="text" name="placa" id="placa"
                       class="form-control form-control-lg shadow-sm rounded-3 border-2"
                       style="border-color: #002366; padding: 14px; font-size: 1.1rem;"
                       value="{{ old('placa', $vehiculo->placa ?? '') }}" required maxlength="7">
            </div>

            {{-- 🚚 Tipo --}}
            <div class="col-md-6 mb-4">
                <label for="tipo" class="form-label fw-semibold text-uppercase text-primary">
                    <i class="bi bi-truck-front me-2"></i> Tipo de Vehículo
                </label>
                <select name="tipo" id="tipo"
                        class="form-select form-select-lg shadow-sm rounded-3 border-2"
                        style="border-color: #002366; padding: 14px; font-size: 1.1rem;" required>
                    <option value="">-- Seleccionar Tipo --</option>
                    @foreach (['Mixer', 'Bomba', 'Pluma', 'Volquete', 'Cisterna', 'Furgón', 'Pickup', 'Automóvil', 'Motocicleta', 'Otros'] as $tipo)
                        <option value="{{ $tipo }}" {{ old('tipo', $vehiculo->tipo ?? '') == $tipo ? 'selected' : '' }}>
                            {{ $tipo }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- 🛠️ Marca y Estado --}}
        <div class="row mb-4">
            <div class="col-md-6 mb-4">
                <label for="marca" class="form-label fw-semibold text-uppercase text-primary">
                    <i class="bi bi-tags-fill me-2"></i> Marca del Vehículo
                </label>
                <select name="marca" id="marca"
                        class="form-select form-select-lg shadow-sm rounded-3 border-2"
                        style="border-color: #002366; padding: 14px; font-size: 1.1rem;" required>
                    <option value="">-- Seleccionar Marca --</option>
                    @foreach ([
                        'Volvo', 'Scania', 'Mercedes-Benz', 'Freightliner', 'MAN',
                        'Iveco', 'Hino', 'Mitsubishi Fuso', 'Hyundai', 'JAC',
                        'Sinotruk (HOWO)', 'Dongfeng', 'Shacman', 'FAW',
                        'Mack', 'Kenworth', 'International', 'Otra'
                    ] as $marca)
                        <option value="{{ $marca }}" {{ old('marca', $vehiculo->marca ?? '') == $marca ? 'selected' : '' }}>
                            {{ $marca }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-4">
                <label for="estado" class="form-label fw-semibold text-uppercase text-primary">
                    <i class="bi bi-gear-wide-connected me-2"></i> Estado del Vehículo
                </label>
                <select name="estado" id="estado"
                        class="form-select form-select-lg shadow-sm rounded-3 border-2"
                        style="border-color: #002366; padding: 14px; font-size: 1.1rem;" required>
                    <option value="">-- Seleccionar Estado --</option>
                    <option value="disponible" {{ old('estado', $vehiculo->estado ?? '') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                    <option value="proceso de vaciado en curso" {{ old('estado', $vehiculo->estado ?? '') == 'proceso de vaciado en curso' ? 'selected' : '' }}>Proceso de vaciado en curso</option>
                    <option value="en mantenimiento" {{ old('estado', $vehiculo->estado ?? '') == 'en mantenimiento' ? 'selected' : '' }}>En Mantenimiento</option>
                </select>
            </div>
        </div>

        {{-- 🧰 Campos adicionales si está en mantenimiento --}}
        <div id="mantenimiento-fields" class="row mb-4" style="display: none;">
            <div class="col-md-6 mb-4">
                <label for="tipo_falla" class="form-label fw-semibold text-uppercase text-danger">
                    <i class="bi bi-exclamation-diamond-fill me-2"></i> Tipo de Falla
                </label>
                <select name="tipo_falla" id="tipo_falla" class="form-select form-select-lg shadow-sm rounded-3 border-2"
                        style="border-color: #8c0000; padding: 14px; font-size: 1.1rem;">
                    <option value="">-- Selecciona tipo --</option>
                    @foreach (['mecánica', 'eléctrica', 'hidráulica', 'neumática', 'otros'] as $falla)
                        <option value="{{ $falla }}" {{ old('tipo_falla', $vehiculo->tipo_falla ?? '') == $falla ? 'selected' : '' }}>{{ ucfirst($falla) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-4">
                <label for="parte_vehiculo" class="form-label fw-semibold text-uppercase text-danger">
                    <i class="bi bi-wrench-adjustable-circle me-2"></i> Parte del Vehículo Afectada
                </label>
                <input type="text" name="parte_vehiculo" id="parte_vehiculo"
                       class="form-control form-control-lg shadow-sm rounded-3 border-2"
                       placeholder="Ej: motor, frenos, bomba hidráulica..."
                       style="border-color: #8c0000; padding: 14px; font-size: 1.1rem;"
                       value="{{ old('parte_vehiculo', $vehiculo->parte_vehiculo ?? '') }}">
            </div>

            <div class="col-12 mb-4">
                <label for="descripcion_falla" class="form-label fw-semibold text-uppercase text-danger">
                    <i class="bi bi-card-text me-2"></i> Descripción Detallada
                </label>
                <textarea name="descripcion_falla" id="descripcion_falla" rows="3"
                          class="form-control shadow-sm rounded-3 border-2"
                          style="border-color: #8c0000; padding: 14px; font-size: 1.1rem;"
                          placeholder="Describe los síntomas, ruidos, alertas, etc.">{{ old('descripcion_falla', $vehiculo->descripcion_falla ?? '') }}</textarea>
            </div>
        </div>

        {{-- Botones --}}
        <div class="mt-5 d-flex justify-content-start gap-4">
            <button type="submit" class="btn text-white px-4 py-2 fs-5 rounded-3 shadow-sm"
                    style="background-color: #b40000;">
                <i class="bi bi-check-circle me-2"></i>
                {{ isset($vehiculo) ? 'Actualizar Vehículo' : 'Registrar Vehículo' }}
            </button>

            <a href="{{ route('admin.vehiculos.index') }}"
               class="btn btn-outline-secondary px-4 py-2 fs-5 rounded-3 shadow-sm">
                <i class="bi bi-x-circle me-2"></i> Cancelar
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const estadoSelect = document.getElementById('estado');
        const mantenimientoFields = document.getElementById('mantenimiento-fields');

        function toggleMantenimientoFields() {
            mantenimientoFields.style.display = estadoSelect.value.toLowerCase() === 'en mantenimiento' ? 'flex' : 'none';
        }

        estadoSelect.addEventListener('change', toggleMantenimientoFields);
        toggleMantenimientoFields(); // Ejecutar al cargar

        // Autoformateo de placa
        const placaInput = document.getElementById('placa');
        placaInput.addEventListener('input', function (e) {
            let valor = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            if (valor.length > 3) {
                valor = valor.slice(0, 3) + '-' + valor.slice(3, 6);
            }
            e.target.value = valor;
        });
    });
</script>
@endpush
