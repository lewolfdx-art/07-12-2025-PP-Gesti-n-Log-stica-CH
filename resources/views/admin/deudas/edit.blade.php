@extends('layouts.admin')

@section('title', 'Editar Deuda')

@section('content')
<div class="max-w-xl mx-auto px-6 py-8 bg-white rounded-xl shadow mt-6">

    <h2 class="text-2xl font-bold text-[#002366] mb-6 flex items-center gap-2">
        <i class="bi bi-pencil-square text-[#b40000] text-3xl"></i> Editar Deuda
    </h2>

    <form action="{{ route('admin.deudas.update', $deuda) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Cliente --}}
        <div>
            <label for="cliente_id" class="block text-sm font-medium text-gray-700 mb-1">Cliente</label>
            <select name="cliente_id" id="cliente_id" class="w-full border border-gray-300 rounded px-4 py-2" required>
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ $deuda->cliente_id == $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Monto --}}
        <div>
            <label for="monto" class="block text-sm font-medium text-gray-700 mb-1">Monto (S/.)</label>
            <input type="number" step="0.01" name="monto" id="monto" value="{{ $deuda->monto }}"
                   class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Fecha --}}
        <div>
            <label for="fecha" class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
            <input type="date" name="fecha" id="fecha" value="{{ $deuda->fecha }}"
                   class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>

        {{-- Estado --}}
        <div>
            <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
            <select name="estado" id="estado" class="w-full border border-gray-300 rounded px-4 py-2" required>
                <option value="pendiente" {{ $deuda->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="abonado" {{ $deuda->estado == 'abonado' ? 'selected' : '' }}>Abonado</option>
                <option value="pagado" {{ $deuda->estado == 'pagado' ? 'selected' : '' }}>Pagado</option>
            </select>
        </div>

        {{-- Observaciones --}}
        <div>
            <label for="observaciones" class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
            <textarea name="observaciones" id="observaciones" rows="3"
                      class="w-full border border-gray-300 rounded px-4 py-2"
                      placeholder="Opcional">{{ $deuda->observaciones }}</textarea>
        </div>

        {{-- Botones --}}
        <div class="flex justify-between mt-6">
            <a href="{{ route('admin.deudas.index') }}"
               class="px-5 py-2 rounded text-sm font-semibold flex items-center gap-1"
               style="background-color: #e5e7eb; color: #374151;">
                <i class="bi bi-arrow-left-circle"></i> Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2 rounded shadow text-sm font-semibold flex items-center gap-2"
                    style="background-color: #b40000; color: white;">
                <i class="bi bi-check-circle"></i> Guardar Cambios
            </button>
        </div>

    </form>
</div>
@endsection
