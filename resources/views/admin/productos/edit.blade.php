@extends('layouts.admin')

@section('title', 'Editar Producto')

@section('content')
<h2 class="text-2xl font-bold mb-4">Editar Producto</h2>

<form action="{{ route('admin.productos.update', $producto) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block font-semibold">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" class="w-full border rounded p-2" required>
    </div>

    <div>
        <label class="block font-semibold">Descripción</label>
        <textarea name="descripcion" class="w-full border rounded p-2" rows="3">{{ old('descripcion', $producto->descripcion) }}</textarea>
    </div>

    <div>
        <label class="block font-semibold">Precio</label>
        <input type="number" name="precio" step="0.01" value="{{ old('precio', $producto->precio) }}" class="w-full border rounded p-2" required>
    </div>

    <div>
        <label class="block font-semibold">Imagen actual</label>
        @if ($producto->imagen)
            <img src="{{ asset('storage/' . $producto->imagen) }}" class="w-24 h-24 object-cover mb-2">
        @else
            <p class="text-gray-500">Sin imagen</p>
        @endif
        <input type="file" name="imagen" class="w-full border rounded p-2">
    </div>

    <div class="flex gap-4 mt-4">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Guardar
        </button>
        <a href="{{ route('admin.productos.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
            Cancelar
        </a>
    </div>
</form>
@endsection
