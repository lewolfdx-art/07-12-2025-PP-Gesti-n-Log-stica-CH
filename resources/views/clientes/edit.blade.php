@extends('layouts.admin')

@section('title', 'Editar Cliente')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
    <h2 class="text-3xl font-extrabold text-[#002366] flex items-center gap-3 mb-8">
        <i class="bi bi-pencil-fill text-[#b40000] text-4xl"></i> Editar Cliente
    </h2>

    {{-- Mostrar errores --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 border border-red-400 p-4 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Nombre -->
        <div>
            <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-1">Nombre</label>
            <input type="text" name="nombre" id="nombre"
                class="w-full border border-gray-300 rounded-lg px-4 py-2"
                value="{{ old('nombre', $cliente->nombre) }}" required>
        </div>

        <!-- DNI -->
        <div>
            <label for="dni" class="block text-sm font-semibold text-gray-700 mb-1">DNI</label>
            <input type="text" name="dni" id="dni"
                class="w-full border border-gray-300 rounded-lg px-4 py-2"
                value="{{ old('dni', $cliente->dni) }}" required>
        </div>

        <!-- Dirección -->
        <div>
            <label for="direccion" class="block text-sm font-semibold text-gray-700 mb-1">Dirección</label>
            <input type="text" name="direccion" id="direccion"
                class="w-full border border-gray-300 rounded-lg px-4 py-2"
                value="{{ old('direccion', $cliente->direccion) }}" required>
        </div>

        <!-- Teléfono -->
        <div>
            <label for="telefono" class="block text-sm font-semibold text-gray-700 mb-1">Teléfono</label>
            <input type="text" name="telefono" id="telefono"
                class="w-full border border-gray-300 rounded-lg px-4 py-2"
                value="{{ old('telefono', $cliente->telefono) }}">
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Correo Electrónico</label>
            <input type="email" name="email" id="email"
                class="w-full border border-gray-300 rounded-lg px-4 py-2"
                value="{{ old('email', $cliente->email) }}">
        </div>

        <!-- Estado -->
        <div>
            <label for="estado" class="block text-sm font-semibold text-gray-700 mb-1">Estado</label>
            <select name="estado" id="estado"
                class="w-full border border-gray-300 rounded-lg px-4 py-2"
                required>
                <option value="activo" {{ $cliente->estado === 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ $cliente->estado === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <!-- Botones -->
        <div class="flex justify-end gap-4 pt-6">
            <a href="{{ route('clientes.index') }}" class="btn-gris">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
            <button type="submit" class="btn-rojo">
                <i class="bi bi-save"></i> Guardar Cambios
            </button>
        </div>
    </form>
</div>
@endsection
