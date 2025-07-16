@extends('layouts.app')

@section('title', 'Obras y Experiencia')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <h2 class="text-4xl font-extrabold text-blue-900 mb-10 text-center uppercase">Proyectos Realizados</h2>

    <!-- Lista de proyectos reales del brochure -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-5 border-l-4 border-red-700 shadow-md hover:shadow-lg transition">
            <h4 class="text-xl font-semibold text-red-700 mb-1">Centro de Salud Militar N°31</h4>
            <p class="text-sm text-gray-700">Huancayo – Obra hospitalaria estratégica.</p>
        </div>
        <div class="bg-white p-5 border-l-4 border-red-700 shadow-md hover:shadow-lg transition">
            <h4 class="text-xl font-semibold text-red-700 mb-1">Multifamiliar Nature Edge</h4>
            <p class="text-sm text-gray-700">Residencial de 14 pisos – Alcor Inmobiliaria.</p>
        </div>
        <div class="bg-white p-5 border-l-4 border-blue-900 shadow-md hover:shadow-lg transition">
            <h4 class="text-xl font-semibold text-blue-900 mb-1">Canalización Río Chilca</h4>
            <p class="text-sm text-gray-700">Tramo Jr. Libertad – Av. Huancavelica con concreto hidráulico.</p>
        </div>
        <div class="bg-white p-5 border-l-4 border-blue-900 shadow-md hover:shadow-lg transition">
            <h4 class="text-xl font-semibold text-blue-900 mb-1">Residencial El Trébol</h4>
            <p class="text-sm text-gray-700">Proyecto multifamiliar de departamentos en Huancayo.</p>
        </div>
        <div class="bg-white p-5 border-l-4 border-red-700 shadow-md hover:shadow-lg transition">
            <h4 class="text-xl font-semibold text-red-700 mb-1">Canalización Río Chilca Jr. Libertad</h4>
            <p class="text-sm text-gray-700">Obra hidráulica – Chilca.</p>
        </div>
        <div class="bg-white p-5 border-l-4 border-blue-900 shadow-md hover:shadow-lg transition">
            <h4 class="text-xl font-semibold text-blue-900 mb-1">Residencial Acropolis</h4>
            <p class="text-sm text-gray-700">Edificio multifamiliar – Cemento Andino.</p>
        </div>
    </div>
</div>
@endsection
