@extends('layouts.admin')

@section('title', 'Editar Producción')

@section('content')
<div class="container max-w-xl mx-auto py-5">
    <h2 class="text-2xl font-bold text-[#002366] mb-4">
        <i class="bi bi-pencil-square"></i> Editar Producción
    </h2>

    <form action="{{ route('admin.produccion.update', $produccion) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="fecha" class="block text-sm font-semibold">Fecha</label>
            <input type="date" name="fecha" class="form-control" value="{{ $produccion->fecha }}" required>
        </div>

        <div class="mb-4">
            <label for="volumen_m3" class="block text-sm font-semibold">Volumen (m³)</label>
            <input type="number" name="volumen_m3" step="0.01" class="form-control" value="{{ $produccion->volumen_m3 }}" required>
        </div>

        <div class="mb-4">
            <label for="observaciones" class="block text-sm font-semibold">Observaciones</label>
            <textarea name="observaciones" rows="3" class="form-control">{{ $produccion->observaciones }}</textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('admin.produccion.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Actualizar
            </button>
        </div>
    </form>
</div>
@endsection
