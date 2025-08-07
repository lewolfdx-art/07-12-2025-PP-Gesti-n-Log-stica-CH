@extends('layouts.admin')

@section('title', 'Nuevo Producto')

@section('content')
<h2 class="text-2xl font-bold mb-4">Registrar Producto</h2>

<form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <div>
        <label class="block font-semibold">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border rounded p-2" required>
    </div>

    <div>
        <label class="block font-semibold">Descripción</label>
        <textarea name="descripcion" class="w-full border rounded p-2" rows="3">{{ old('descripcion') }}</textarea>
    </div>

    <div>
        <label class="block font-semibold">Categoría</label>
        <select name="categoria" class="w-full border rounded p-2" required>
            <option value="">-- Selecciona una categoría --</option>
            <option value="Tipos de Concreto" {{ old('categoria') == 'Tipos de Concreto' ? 'selected' : '' }}>Tipos de Concreto</option>
            <option value="Servicios Complementarios" {{ old('categoria') == 'Servicios Complementarios' ? 'selected' : '' }}>Servicios Complementarios</option>
        </select>
    </div>

    <div>
        <label class="block font-semibold">Precio</label>
        <input type="number" name="precio" value="{{ old('precio') }}" class="w-full border rounded p-2" step="0.01" required>
    </div>

    <div>
        <label class="block font-semibold">Imagen (opcional)</label>
        <input type="file" name="imagen" class="w-full border rounded p-2">
    </div>

    <div class="flex gap-4 mt-4">
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Guardar</button>
        <a href="{{ route('admin.productos.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">Cancelar</a>
    </div>
</form>
@endsection

