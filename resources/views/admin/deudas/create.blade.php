@extends('layouts.admin')

@section('title', 'Registrar Deuda')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8 bg-white rounded-xl shadow">
    <h2 class="text-2xl font-bold text-[#002366] mb-6 flex items-center gap-2">
        <i class="bi bi-plus-circle-fill text-[#b40000]"></i> Nueva Deuda
    </h2>

    <form action="{{ route('admin.deudas.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="cliente_id" class="block font-semibold mb-1">Cliente</label>
            <select name="cliente_id" id="cliente_id" class="w-full border border-gray-300 rounded px-3 py-2">
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="monto" class="block font-semibold mb-1">Monto (S/)</label>
            <input type="number" step="0.01" name="monto" id="monto" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="fecha" class="block font-semibold mb-1">Fecha</label>
            <input type="date" name="fecha" id="fecha" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="estado" class="block font-semibold mb-1">Estado</label>
            <select name="estado" id="estado" class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="pendiente">Pendiente</option>
                <option value="abonado">Abonado</option>
                <option value="pagado">Pagado</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="observaciones" class="block font-semibold mb-1">Observaciones</label>
            <textarea name="observaciones" id="observaciones" rows="3" class="w-full border border-gray-300 rounded px-3 py-2"></textarea>
        </div>

        <div class="flex justify-end gap-4 mt-6">
            <a href="{{ route('admin.deudas.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
            <button type="submit" class="btn-rojo px-4 py-2 text-sm">
                <i class="bi bi-save"></i> Guardar Deuda
            </button>
        </div>
    </form>
</div>
@endsection
