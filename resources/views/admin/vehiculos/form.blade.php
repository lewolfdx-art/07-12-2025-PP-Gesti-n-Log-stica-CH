@extends('layouts.admin')

@section('title', isset($vehiculo) ? 'Editar Vehículo' : 'Registrar Nuevo Vehículo')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8 bg-white rounded-4 shadow-sm border">
    <h2 class="text-2xl fw-bold text-[#002366] mb-6 d-flex align-items-center gap-2">
        <i class="bi bi-truck-front-fill text-danger"></i>
        {{ isset($vehiculo) ? 'Editar Vehículo' : 'Registrar Nuevo Vehículo' }}
    </h2>

    {{-- 📌 FORMULARIO --}}
    <form method="POST" action="{{ isset($vehiculo) ? route('admin.vehiculos.update', $vehiculo) : route('admin.vehiculos.store') }}">
        @csrf
        @if (isset($vehiculo))
            @method('PUT')
        @endif

        {{-- 🔴 Mostrar errores de validación --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 🚛 Placa --}}
        <div class="mb-4">
            <label for="placa" class="block fw-semibold mb-1">Placa del Vehículo</label>
            <input type="text" name="placa" id="placa"
                class="form-control border rounded px-3 py-2"
                value="{{ old('placa', $vehiculo->placa ?? '') }}" required maxlength="7">
        </div>

        {{-- 🚚 Tipo --}}
        <div class="mb-4">
            <label for="tipo" class="block fw-semibold mb-1">Tipo de Vehículo</label>
            <select name="tipo" id="tipo" class="form-select border rounded px-3 py-2" required>
                <option value="">-- Seleccionar Tipo --</option>
                @foreach (['Mixer', 'Bomba', 'Pluma', 'Volquete', 'Cisterna', 'Furgón', 'Pickup', 'Automóvil', 'Motocicleta', 'Otros'] as $tipo)
                    <option value="{{ $tipo }}" {{ old('tipo', $vehiculo->tipo ?? '') == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                @endforeach
            </select>
        </div>

        {{-- 🏷 Marca --}}
        <div class="mb-4">
            <label for="marca" class="block fw-semibold mb-1">Marca del Vehículo</label>
            <select name="marca" id="marca" class="form-select border rounded px-3 py-2" required>
                <option value="">-- Seleccionar Marca --</option>
                @foreach ([
                    'Volvo', 'Scania', 'Mercedes-Benz', 'Freightliner', 'MAN',
                    'Iveco', 'Hino', 'Mitsubishi Fuso', 'Hyundai', 'JAC',
                    'Sinotruk (HOWO)', 'Dongfeng', 'Shacman', 'FAW',
                    'Mack', 'Kenworth', 'International', 'Otra'
                ] as $marca)
                    <option value="{{ $marca }}" {{ old('marca', $vehiculo->marca ?? '') == $marca ? 'selected' : '' }}>{{ $marca }}</option>
                @endforeach
            </select>
        </div>

        {{-- ⚙ Estado --}}
        <div class="mb-4">
            <label for="estado" class="block fw-semibold mb-1">Estado del Vehículo</label>
            <select name="estado" id="estado" class="form-select border rounded px-3 py-2" required>
                <option value="">-- Seleccionar Estado --</option>
                <option value="disponible" {{ old('estado', $vehiculo->estado ?? '') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="proceso de vaciado en curso" {{ old('estado', $vehiculo->estado ?? '') == 'proceso de vaciado en curso' ? 'selected' : '' }}>Proceso de vaciado en curso</option>
                <option value="en mantenimiento" {{ old('estado', $vehiculo->estado ?? '') == 'en mantenimiento' ? 'selected' : '' }}>En Mantenimiento</option>
            </select>
        </div>

        {{-- 🔧 Campos de mantenimiento si aplica --}}
        <div id="mantenimiento-fields" class="mb-4" style="display: none;">
            <label for="tipo_falla" class="block fw-semibold mb-1">Tipo de Falla</label>
            <input type="text" name="tipo_falla" id="tipo_falla"
                class="form-control border rounded px-3 py-2"
                value="{{ old('tipo_falla', $vehiculo->tipo_falla ?? '') }}">

            <label for="parte_vehiculo" class="block fw-semibold mt-3 mb-1">Parte Afectada</label>
            <input type="text" name="parte_vehiculo" id="parte_vehiculo"
                class="form-control border rounded px-3 py-2"
                value="{{ old('parte_vehiculo', $vehiculo->parte_vehiculo ?? '') }}">

            <label for="descripcion_falla" class="block fw-semibold mt-3 mb-1">Descripción</label>
            <textarea name="descripcion_falla" id="descripcion_falla" rows="2"
                class="form-control border rounded px-3 py-2">{{ old('descripcion_falla', $vehiculo->descripcion_falla ?? '') }}</textarea>
        </div>

        {{-- ✅ BOTONES CON ESTILO ROJO Y GRIS --}}
        <div class="d-flex justify-content-end gap-3 mt-4">
            <a href="{{ route('admin.vehiculos.index') }}" 
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
            <button type="submit" class="btn-rojo px-4 py-2 text-sm">
                <i class="bi bi-save"></i> {{ isset($vehiculo) ? 'Actualizar Vehículo' : 'Registrar Vehículo' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const estadoSelect = document.getElementById('estado');
        const mantenimientoFields = document.getElementById('mantenimiento-fields');
        const placaInput = document.getElementById('placa');

        function formatearPlaca(valor) {
            valor = valor.toUpperCase().replace(/[^A-Z0-9]/g, '');
            return valor.length > 3 ? valor.slice(0, 3) + '-' + valor.slice(3, 6) : valor;
        }

        if (placaInput) {
            placaInput.addEventListener('input', function (e) {
                e.target.value = formatearPlaca(e.target.value);
            });
            placaInput.value = formatearPlaca(placaInput.value);
        }

        function toggleMantenimientoFields() {
            if (!estadoSelect || !mantenimientoFields) return;
            const estado = estadoSelect.value.trim().toLowerCase();
            mantenimientoFields.style.display = estado === 'en mantenimiento' ? 'block' : 'none';
        }

        if (estadoSelect) {
            estadoSelect.addEventListener('change', toggleMantenimientoFields);
            toggleMantenimientoFields();
        }
    });
</script>
@endpush
