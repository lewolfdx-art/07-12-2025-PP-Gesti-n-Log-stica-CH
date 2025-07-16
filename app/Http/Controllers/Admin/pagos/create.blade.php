@extends('layouts.admin')

@section('title', 'Registrar Pago')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Registrar Nuevo Pago</h2>

    <form action="{{ route('admin.pagos.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-xl">
        @csrf

        <div class="mb-4">
            <label for="cliente_id" class="block text-sm font-medium">Cliente</label>
            <select name="cliente_id" id="cliente_id" required class="w-full border-gray-300 rounded mt-1">
                <option value="">Seleccione un cliente</option>
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="monto" class="block text-sm font-medium">Monto</label>
            <input type="number" name="monto" id="monto" step="0.01" required class="w-full border-gray-300 rounded mt-1">
        </div>

        <div class="mb-4">
            <label for="metodo" class="block text-sm font-medium">Método de Pago</label>
            <input type="text" name="metodo" id="metodo" required class="w-full border-gray-300 rounded mt-1">
        </div>

        <div class="mb-6">
            <label for="fecha" class="block text-sm font-medium">Fecha</label>
            <input type="date" name="fecha" id="fecha" required class="w-full border-gray-300 rounded mt-1">
        </div>

        <button type="submit" class="bg-[#002366] text-white px-6 py-2 rounded hover:bg-blue-800">Guardar Pago</button>
        <a href="{{ route('admin.pagos.index') }}" class="ml-4 text-gray-600 hover:underline">Cancelar</a>
    </form>
@endsection
