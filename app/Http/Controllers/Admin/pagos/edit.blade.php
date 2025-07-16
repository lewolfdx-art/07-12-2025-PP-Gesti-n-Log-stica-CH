@extends('layouts.admin')

@section('title', 'Editar Pago')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8 bg-white rounded-xl shadow">
    <h2 class="text-2xl font-bold text-[#002366] mb-6 flex items-center gap-2">
        <i class="bi bi-pencil-square text-[#b40000]"></i> Editar Pago
    </h2>

    <form action="{{ route('admin.pagos.update', $pago) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Cliente --}}
        <div class="mb-4">
            <label for="cliente_id" class="block font-semibold text-sm text-gray-700 mb-1">Cliente</label>
            <select name="cliente_id" id="cliente_id" required
                class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-200">
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ $pago->cliente_id == $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Monto --}}
        <div class="mb-4">
            <label for="monto" class="block font-semibold text-sm text-gray-700 mb-1">Monto (S/)</label>
            <input type="number" name="monto" id="monto" step="0.01" value="{{ $pago->monto }}" required
                class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-200">
        </div>

        {{-- Método --}}
        <div class="mb-4">
            <label for="metodo" class="block font-semibold text-sm text-gray-700 mb-1">Método de Pago</label>
            <input type="text" name="metodo" id="metodo" value="{{ $pago->metodo }}" required
                class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-200">
        </div>

        {{-- Fecha --}}
        <div class="mb-4">
            <label for="fecha" class="block font-semibold text-sm text-gray-700 mb-1">Fecha</label>
            <input type="date" name="fecha" id="fecha" value="{{ $pago->fecha }}" required
                class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-200">
        </div>

        {{-- Botones --}}
        <div class="flex justify-end gap-4 mt-6">
            <a href="{{ route('admin.pagos.index') }}" class="btn-gris">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
            <button type="submit" class="btn-azul">
                <i class="bi bi-save"></i> Actualizar Pago
            </button>
        </div>
    </form>
</div>
@endsection
