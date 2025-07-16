@extends('layouts.app')

@section('title', 'Contacto - Concretera Huancayo')

@section('content')
    <h2 class="text-2xl font-bold text-[#002366] mb-4">Contáctanos</h2>

    <form action="#" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-medium text-gray-800">Nombre</label>
            <input type="text" name="nombre" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-medium text-gray-800">Correo electrónico</label>
            <input type="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-medium text-gray-800">Número de teléfono</label>
            <input type="tel" name="telefono" class="w-full border border-gray-300 rounded px-3 py-2" required placeholder="Ej. 987654321">
        </div>

        <div>
            <label class="block font-medium text-gray-800">Mensaje</label>
            <textarea name="mensaje" rows="4" class="w-full border border-gray-300 rounded px-3 py-2" required></textarea>
        </div>

        <button type="submit" style="background-color: #b40000; color: white; padding: 0.5rem 1.25rem; border: none; border-radius: 0.375rem;">
            Enviar mensaje
        </button>
    </form>
@endsection
