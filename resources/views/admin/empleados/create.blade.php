@extends('layouts.admin')

@section('title', isset($empleado) ? 'Editar Empleado' : 'Registrar Empleado')

@section('content')
<div class="container py-6 max-w-3xl mx-auto bg-white rounded-lg shadow-lg px-8">
    <h2 class="text-3xl font-extrabold text-[#002366] mb-6">
        {{ isset($empleado) ? 'Editar Empleado' : 'Registrar Nuevo Empleado' }}
    </h2>

    <form method="POST" action="{{ isset($empleado) ? route('admin.empleados.update', $empleado) : route('admin.empleados.store') }}">
        @csrf
        @if (isset($empleado))
            @method('PUT')
        @endif

        <div class="mb-5">
            <label for="nombre" class="block mb-2 font-semibold text-[#002366]">Nombre</label>
            <input type="text" name="nombre" id="nombre"
                   value="{{ old('nombre', $empleado->nombre ?? '') }}"
                   required
                   class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" />
            @error('nombre')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-5"> {{-- 👈 este es el nuevo bloque para DNI --}}
            <label for="dni" class="block mb-2 font-semibold text-[#002366]">DNI</label>
            <input type="text" name="dni" id="dni"
                   value="{{ old('dni', $empleado->dni ?? '') }}"
                   required maxlength="8"
                   class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" />
            @error('dni')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="cargo" class="block mb-2 font-semibold text-[#002366]">Cargo</label>
            <input type="text" name="cargo" id="cargo"
                   value="{{ old('cargo', $empleado->cargo ?? '') }}"
                   required
                   class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" />
            @error('cargo')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="telefono" class="block mb-2 font-semibold text-[#002366]">Teléfono</label>
            <input type="text" name="telefono" id="telefono"
                   value="{{ old('telefono', $empleado->telefono ?? '') }}"
                   class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" />
            @error('telefono')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

{{-- Email (dividido en dos partes) --}}
<div class="mb-5">
    <label for="email_user" class="block mb-2 font-semibold text-[#002366]">Correo electrónico</label>
    
    <div class="flex gap-2">
        {{-- Parte del nombre (usuario) --}}
        <input type="text" id="email_user" name="email_user"
               value="{{ old('email_user') }}"
               placeholder="nombre.usuario"
               class="w-1/2 px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 transition" />

        {{-- Parte del dominio --}}
        <select id="email_domain" name="email_domain"
                class="w-1/2 px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-600 focus:outline-none">
            <option value="@gmail.com">gmail.com — Google</option>
            <option value="@hotmail.com">hotmail.com — Microsoft (antiguo Outlook)</option>
            <option value="@outlook.com">outlook.com — Outlook</option>
            <option value="@live.com">live.com — Microsoft</option>
            <option value="@yahoo.com">yahoo.com — Yahoo</option>
            <option value="@yahoo.es">yahoo.es — Yahoo España</option>
            <option value="@icloud.com">icloud.com — Apple</option>
            <option value="@me.com">me.com — Apple (anterior)</option>
            <option value="@msn.com">msn.com — MSN</option>
            <option value="@aol.com">aol.com — AOL</option>
            <option value="@protonmail.com">protonmail.com — ProtonMail</option>
            <option value="@zoho.com">zoho.com — Zoho</option>
            <option value="@gmx.com">gmx.com — GMX</option>
            <option value="@mail.com">mail.com — Mail.com</option>
            <option value="@yandex.com">yandex.com — Yandex</option>
            <option value="@tutanota.com">tutanota.com — Tutanota</option>
        </select>
    </div>

    {{-- Validación --}}
    @error('email_user')
        <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
    @enderror
    @error('email_domain')
        <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
    @enderror
</div>


        <div class="mb-6">
            <label for="estado" class="block mb-2 font-semibold text-[#002366]">Estado</label>
            <select name="estado" id="estado" class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                <option value="activo" {{ (old('estado', $empleado->estado ?? '') === 'activo') ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ (old('estado', $empleado->estado ?? '') === 'inactivo') ? 'selected' : '' }}>Inactivo</option>
            </select>
            @error('estado')
                <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4">
            <button type="submit"
                class="flex-1 bg-gradient-to-br from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold py-3 rounded-md shadow-md transition transform hover:scale-[1.03]">
                {{ isset($empleado) ? 'Actualizar' : 'Registrar' }}
            </button>

            <a href="{{ route('admin.empleados.index') }}"
               class="flex-1 text-center bg-blue-100 hover:bg-blue-200 text-[#002366] font-semibold py-3 rounded-md shadow-md transition">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
