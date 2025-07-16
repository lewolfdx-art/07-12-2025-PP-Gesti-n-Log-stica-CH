    @extends('layouts.admin')

    @section('title', 'Gestión de Productos')

    @php
        use Illuminate\Support\Str;
    @endphp

    @section('content')
    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="inline-block px-4 py-2 bg-gray-300 text-[#002366] font-semibold rounded hover:bg-gray-400 transition">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <h2 class="text-2xl font-extrabold text-blue-900">Gestión de Productos</h2>
        </div>

        <a href="{{ route('admin.productos.create') }}" class="btn-rojo">
            <i class="bi bi-plus-circle"></i> Nuevo Producto
        </a>
    </div>

    @if($productos->isEmpty())
        <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded shadow mb-6">
            <i class="bi bi-exclamation-triangle-fill"></i> No hay productos registrados.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 rounded shadow">
                <thead class="bg-gray-100 text-[#002366] font-bold">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Nombre</th>
                        <th class="py-3 px-4">Descripción</th>
                        <th class="py-3 px-4">Precio</th>
                        <th class="py-3 px-4">Imagen</th>
                        <th class="py-3 px-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productos as $producto)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2 px-4">{{ $producto->id }}</td>
                            <td class="py-2 px-4">{{ $producto->nombre }}</td>
                            <td class="py-2 px-4">
                                {{ $producto->descripcion ? Str::limit($producto->descripcion, 60) : 'Sin descripción' }}
                            </td>
                            <td class="py-2 px-4">S/. {{ number_format($producto->precio, 2) }}</td>
                            <td class="py-2 px-4">
                                @if ($producto->imagen)
                                    <img src="{{ asset('storage/' . $producto->imagen) }}" class="w-16 h-16 object-cover rounded">
                                @else
                                    <span class="text-gray-500">Sin imagen</span>
                                @endif
                            </td>
                            <td class="py-2 px-4 flex flex-wrap gap-2">
                                <a href="{{ route('admin.productos.edit', $producto) }}" class="px-4 py-1 bg-blue-600 text-white rounded hover:bg-blue-800">Editar</a>
                                <form action="{{ route('admin.productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-4 py-1 bg-red-600 text-white rounded hover:bg-red-800">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    @endsection
