{{-- resources/views/public/contacto.blade.php --}}
@extends('layouts.app')

@section('title', 'Contacto - Concretera Huancayo')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-6">
    <h2 class="text-2xl md:text-3xl font-bold text-[#002366] mb-8 text-center md:text-left">
        Contáctanos
    </h2>

    <!-- Mensaje de éxito -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-8 text-center font-medium text-sm md:text-base">
            {{ session('success') }}
        </div>
    @endif

    <!-- Errores generales -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-8">
            <strong class="block mb-2">Por favor corrige los siguientes errores:</strong>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contacto.store') }}" method="POST" class="bg-gray-50 rounded-lg shadow-lg p-8 md:p-10 space-y-7">
        @csrf

        <div>
            <label class="block text-gray-700 font-medium mb-2">Nombre completo</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" 
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 @error('nombre') border-red-500 @enderror"
                   placeholder="Ej. Juan Pérez Gómez" required>
            @error('nombre')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-2">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" 
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 @error('email') border-red-500 @enderror"
                   placeholder="tucorreo@ejemplo.com" required>
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-2">Celular (solo 9 dígitos)</label>
            <input type="text" inputmode="numeric" maxlength="11" name="telefono" 
                   value="{{ old('telefono') }}" 
                   placeholder="987 654 321"
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 @error('telefono') border-red-500 @enderror"
                   id="telefono" required>
            @error('telefono')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-2">Mensaje</label>
            <textarea name="mensaje" rows="5" 
                      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 @error('mensaje') border-red-500 @enderror"
                      placeholder="Escribe aquí tu consulta o pedido..." required>{{ old('mensaje') }}</textarea>
            @error('mensaje')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="text-center md:text-left pt-4">
            <button type="submit" style="background-color: #b40000; color: white; padding: 0.5rem 1.25rem; border: none; border-radius: 0.375rem;">
                Enviar mensaje
            </button>
        </div>
    </form>
</div>

{{-- JavaScript para controlar el campo teléfono --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const telefonoInput = document.getElementById('telefono');
        const form = telefonoInput.closest('form');
    
        // Formatear mientras escribe (solo visual)
        telefonoInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, ''); // Quita todo lo que no sea número
            if (value.length > 9) value = value.substr(0, 9);
    
            // Formatear con espacios (solo para mostrar)
            if (value.length > 6) {
                value = value.substr(0, 3) + ' ' + value.substr(3, 3) + ' ' + value.substr(6);
            } else if (value.length > 3) {
                value = value.substr(0, 3) + ' ' + value.substr(3);
            }
    
            e.target.value = value;
        });
    
        // ANTES DE ENVIAR: quitar espacios y dejar solo los 9 dígitos puros
        form.addEventListener('submit', function () {
            let cleanNumber = telefonoInput.value.replace(/\D/g, ''); // Quita espacios
            telefonoInput.value = cleanNumber; // Laravel recibe solo números: 927573596
        });
    });
    </script>
@endsection