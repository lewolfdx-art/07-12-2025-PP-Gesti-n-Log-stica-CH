@extends('layouts.admin')

@section('title', 'Detalles del Empleado')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    {{-- 🏷️ Título --}}
    <h2 class="text-3xl font-extrabold text-[#002366] mb-6 flex items-center gap-2">
        <i class="bi bi-person-badge-fill text-[#b40000] text-3xl"></i> Detalles del Empleado
    </h2>

    {{-- 📦 Tarjeta con información --}}
    <div class="bg-white rounded-xl shadow p-8 space-y-4">
        <div>
            <label class="font-semibold text-gray-700">Nombre:</label>
            <div class="text-lg text-gray-800">{{ $empleado->nombre }}</div>
        </div>
        
        <div>
            <label class="font-semibold text-gray-700">DNI:</label>
            <div class="text-lg text-gray-800">{{ $empleado->dni }}</div>
        </div>
        
        <div>
            <label class="font-semibold text-gray-700">Cargo:</label>
            <div class="text-lg text-gray-800">{{ $empleado->cargo }}</div>
        </div>

        <div>
            <label class="font-semibold text-gray-700">Teléfono:</label>
            <div class="text-lg text-gray-800">{{ $empleado->telefono }}</div>
        </div>

        <div>
            <label class="font-semibold text-gray-700">Correo electrónico:</label>
            <div class="text-lg text-gray-800">{{ $empleado->email }}</div>
        </div>

        <div>
            <label class="font-semibold text-gray-700">Estado:</label>
            @if ($empleado->estado === 'activo')
                <span class="inline-block bg-green-600 text-white px-3 py-1 rounded-full text-xs">Activo</span>
            @else
                <span class="inline-block bg-red-600 text-white px-3 py-1 rounded-full text-xs">Inactivo</span>
            @endif
        </div>

        {{-- 🔘 Botones --}}
        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('admin.empleados.index') }}" class="btn-gris">
                <i class="bi bi-arrow-left-circle"></i> Volver
            </a>

            <a href="{{ route('admin.empleados.edit', $empleado) }}" class="btn-azul">
                <i class="bi bi-pencil-fill"></i> Editar
            </a>

            {{-- 🗑 Botón Eliminar --}}
            <form action="{{ route('admin.empleados.destroy', $empleado) }}" method="POST" 
                  onsubmit="return confirm('¿Eliminar este empleado?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-rojo">
                    <i class="bi bi-trash"></i> Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
