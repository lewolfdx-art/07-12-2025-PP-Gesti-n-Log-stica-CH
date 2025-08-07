@extends('layouts.admin')

@section('title', 'Editar Producto')

@section('content')
<div class="container py-6 max-w-3xl mx-auto bg-white rounded-lg shadow-lg px-8">
    <h2 class="text-3xl font-extrabold text-[#002366] mb-6">Editar Producto</h2>

    <form action="{{ route('admin.productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Nombre -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold text-[#002366]">Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}"
                required
                class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
        </div>

        <!-- Descripción -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold text-[#002366]">Descripción</label>
            <textarea name="descripcion" rows="3"
                class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">{{ old('descripcion', $producto->descripcion) }}</textarea>
        </div>
        <!-- Categoría -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold text-[#002366]">Categoría</label>
            <select name="categoria"
                class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition"
                required>
                <option value="">-- Selecciona una categoría --</option>
                <option value="Tipos de Concreto" {{ old('categoria', $producto->categoria) == 'Tipos de Concreto' ? 'selected' : '' }}>Tipos de Concreto</option>
                <option value="Servicios Complementarios" {{ old('categoria', $producto->categoria) == 'Servicios Complementarios' ? 'selected' : '' }}>Servicios Complementarios</option>
            </select>
        </div>
        <!-- Precio -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold text-[#002366]">Precio (S/)</label>
            <input type="number" name="precio" step="0.01" value="{{ old('precio', $producto->precio) }}"
                required
                class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
        </div>

        <!-- Imagen actual -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold text-[#002366]">Imagen actual</label>
            @if ($producto->imagen)
                <img src="{{ asset('storage/' . $producto->imagen) }}" class="w-24 h-24 object-cover mb-2 rounded-md shadow">
            @else
                <p class="text-gray-500 mb-2">Sin imagen</p>
            @endif
            <input type="file" name="imagen"
                class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
        </div>

        <!-- Botones -->
        <div class="flex gap-4 mt-6">
            <button type="submit"
                class="flex-1 bg-gradient-to-br from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold py-3 rounded-md shadow-md transition transform hover:scale-[1.03]">
                Guardar Cambios
            </button>

            <a href="{{ route('admin.productos.index') }}"
                class="flex-1 text-center bg-blue-100 hover:bg-blue-200 text-[#002366] font-semibold py-3 rounded-md shadow-md transition">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
