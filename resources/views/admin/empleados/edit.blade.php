@extends('layouts.admin')

@section('title', 'Editar Empleado')

@section('content')
<div class="container py-6 max-w-3xl mx-auto bg-white rounded-lg shadow-lg px-8">
    <h2 class="text-3xl font-extrabold text-[#002366] mb-6">Editar Empleado</h2>

    <form method="POST" action="{{ route('admin.empleados.update', $empleado) }}">
        @csrf
        @method('PUT')

        <div class="mb-5">
            <label for="nombre" class="block mb-2 font-semibold text-[#002366]">Nombre</label>
            <input type="text" name="nombre" id="nombre"
                   value="{{ old('nombre', $empleado->nombre) }}"
                   required
                   class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" />
            @error('nombre')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="cargo" class="block mb-2 font-semibold text-[#002366]">Cargo</label>
            <input type="text" name="cargo" id="cargo"
                   value="{{ old('cargo', $empleado->cargo) }}"
                   required
                   class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" />
            @error('cargo')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="telefono" class="block mb-2 font-semibold text-[#002366]">Teléfono</label>
            <input type="text" name="telefono" id="telefono"
                   value="{{ old('telefono', $empleado->telefono) }}"
                   class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" />
            @error('telefono')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="email" class="block mb-2 font-semibold text-[#002366]">Correo electrónico</label>
            <input type="email" name="email" id="email"
                   value="{{ old('email', $empleado->email) }}"
                   class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" />
            @error('email')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="estado" class="block mb-2 font-semibold text-[#002366]">Estado</label>
            <select name="estado" id="estado" class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                <option value="activo" {{ old('estado', $empleado->estado) === 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ old('estado', $empleado->estado) === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
            @error('estado')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4">
            <button type="submit"
                class="flex-1 bg-gradient-to-br from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold py-3 rounded-md shadow-md transition transform hover:scale-[1.03]">
                Actualizar
            </button>

            <a href="{{ route('admin.empleados.index') }}"
               class="flex-1 text-center bg-blue-100 hover:bg-blue-200 text-[#002366] font-semibold py-3 rounded-md shadow-md transition">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
