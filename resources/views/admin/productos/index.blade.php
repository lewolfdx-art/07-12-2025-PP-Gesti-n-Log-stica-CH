@extends('layouts.admin')

@section('title', 'Gestión de Productos')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
<div class="w-full px-6">

    {{-- 🏷️ Encabezado --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-extrabold text-[#002366] flex items-center gap-3">
            <i class="bi bi-box-seam text-[#b40000] text-3xl"></i> Gestión de Productos
        </h2>

        {{-- 🔴 Botón Volver al Panel --}}
        <a href="{{ route('admin.inicio') }}" class="btn-rojo">
            <i class="bi bi-arrow-left-circle"></i> Volver al Panel
        </a>
    </div>

    {{-- ✅ Botón para crear nuevo producto --}}
    <div class="mb-4">
        <a href="{{ route('admin.productos.create') }}" class="btn-rojo inline-flex items-center gap-2">
            <i class="bi bi-plus-circle"></i> Nuevo Producto
        </a>
    </div>

    @if($productos->isEmpty())
        {{-- ⚠️ Mensaje si no hay productos --}}
        <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded shadow mb-6">
            <i class="bi bi-exclamation-triangle-fill"></i> No hay productos registrados.
        </div>
    @else
        {{-- 📋 Tabla de productos --}}
        <div class="w-full overflow-x-auto rounded-lg shadow bg-white px-4 py-2">

            <table class="table-auto w-full text-sm">
                <thead class="bg-gray-100 text-[#002366] font-semibold border-b-2 border-[#002366]">
                    <tr class="text-left text-sm uppercase tracking-wider">
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Descripción</th>
                        <th class="px-4 py-3">Categoría</th>
                        <th class="px-4 py-3">Precio</th>
                        <th class="px-4 py-3">Imagen</th>
                        <th class="px-4 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700">
                    @foreach ($productos as $producto)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $producto->id }}</td>
                            <td class="px-4 py-2">{{ $producto->nombre }}</td>
                            <td class="px-4 py-2">
                                {{ $producto->descripcion ? Str::limit($producto->descripcion, 60) : 'Sin descripción' }}
                            </td>
                            <td class="px-4 py-2">{{ $producto->categoria ?? 'No definida' }}</td>

                            <td class="px-4 py-2">S/. {{ number_format($producto->precio, 2) }}</td>
                            <td class="px-4 py-2">
                                @if ($producto->imagen)
                                    <img src="{{ asset('storage/' . $producto->imagen) }}" class="w-16 h-16 object-cover rounded">
                                @else
                                    <span class="text-gray-500">Sin imagen</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 flex flex-wrap gap-2">
                                {{-- 👁 Mostrar --}}
                                <a href="{{ route('admin.productos.show', $producto) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm font-medium rounded hover:bg-green-700 transition">
                                    <i class="bi bi-eye me-1"></i> Ver
                                </a>

                                {{-- ✏ Editar --}}
                                <a href="{{ route('admin.productos.edit', $producto) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm font-medium rounded hover:bg-blue-700 transition">
                                    <i class="bi bi-pencil me-1"></i> Editar
                                </a>

                                {{-- 🗑 Eliminar --}}
                                <form action="{{ route('admin.productos.destroy', $producto) }}" method="POST" 
                                      onsubmit="return confirm('¿Eliminar este producto?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition">
                                        <i class="bi bi-trash me-1"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
