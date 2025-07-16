@extends('layouts.admin')

@section('title', 'Detalle del Producto')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <h2 class="text-3xl font-extrabold text-blue-900 mb-6 flex items-center gap-2">
        <i class="bi bi-box-seam text-[#b40000] text-3xl"></i> Detalle del Producto
    </h2>

    <div class="bg-white rounded-xl shadow p-6 space-y-4">
        <p><strong class="text-[#002366]">Nombre:</strong> {{ $producto->nombre }}</p>

        <p><strong class="text-[#002366]">Categoría:</strong> {{ $producto->categoria ?? 'Sin categoría' }}</p>

        <p><strong class="text-[#002366]">Precio:</strong> S/. {{ number_format($producto->precio, 2) }}</p>

        <p><strong class="text-[#002366]">Descripción:</strong>
            {{ $producto->descripcion ?? 'Sin descripción' }}
        </p>

        @if($producto->imagen)
            <div>
                <strong class="text-[#002366]">Imagen:</strong>
                <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen de {{ $producto->nombre }}" class="w-48 h-48 object-cover mt-2 rounded shadow">
            </div>
        @endif

        <div class="flex gap-4 mt-6">
            <a href="{{ route('admin.productos.index') }}" class="btn-gris">
                <i class="bi bi-arrow-left"></i> Volver
            </a>

            <a href="{{ route('admin.productos.edit', $producto) }}" class="btn-azul">
                <i class="bi bi-pencil-square"></i> Editar
            </a>
        </div>
    </div>
</div>
@endsection
