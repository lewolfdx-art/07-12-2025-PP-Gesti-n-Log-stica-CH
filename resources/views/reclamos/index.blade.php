@extends('layouts.app')

@section('title', 'Libro de Reclamaciones - Concretera Huancayo')

@section('content')
    <h2 class="text-2xl font-bold text-[#002366] mb-4">Libro de Reclamaciones</h2>

    <p class="text-gray-700 mb-4">
        Si tienes un reclamo o sugerencia, completa el siguiente formulario o descarga el PDF oficial del Libro de Reclamaciones.
    </p>

    <form action="#" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-medium text-gray-800">Nombre completo</label>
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
            <label class="block font-medium text-gray-800">Reclamo / Sugerencia</label>
            <textarea name="reclamo" rows="4" class="w-full border border-gray-300 rounded px-3 py-2" required></textarea>
        </div>

        <button type="submit"
            style="background-color: #b40000 !important"
            class="inline-block text-white font-bold px-6 py-3 rounded shadow-md border-l-4 border-[#b40000] hover:shadow-xl transition">
            Enviar Reclamo
        </button>
    </form>

    <div class="mt-6">
        <a href="{{ asset('libro-reclamaciones.pdf') }}" target="_blank"
           class="text-[#b40000] font-semibold hover:underline">
            📄 Descargar libro oficial (PDF)
        </a>
    </div>
@endsection
