@extends('layouts.app')

@section('title', 'Productos y Servicios - Concretera Huancayo')

@php
    use Illuminate\Support\Str;
    $tipos = $productos->where('categoria', 'Tipos de Concreto');
    $servicios = $productos->where('categoria', 'Servicios Complementarios');
@endphp

@section('content')
<!-- 🎯 Título principal -->
<div class="text-center mb-12">
    <h1 class="text-4xl font-extrabold text-[#b40000] uppercase">Nuestros Productos y Servicios</h1>
    <p class="mt-3 text-gray-700 text-lg max-w-2xl mx-auto">
        Ofrecemos concreto premezclado y servicios complementarios para garantizar la excelencia en cada obra.
    </p>
</div>

<!-- 📌 Tipos de Concreto -->
<section class="mb-16">
    <h2 class="text-2xl font-bold text-[#002366] mb-6">Tipos de Concreto</h2>

    {{-- Productos reales desde la base de datos --}}
    @if ($tipos->isEmpty())
        <p class="text-gray-500">Aún no hay productos de esta categoría.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            @foreach ($tipos as $producto)
                <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
                    <h3 class="text-xl font-semibold text-[#b40000] mb-1">{{ $producto->nombre }}</h3>
                    <p class="text-gray-700 text-sm mb-2">{{ Str::limit($producto->descripcion, 100) }}</p>
                    <p class="text-red-600 font-bold text-lg mb-2">S/ {{ number_format($producto->precio, 2) }}</p>
                    @if ($producto->imagen)
                        <img src="{{ asset('storage/' . $producto->imagen) }}" class="w-full h-40 object-cover rounded">
                    @else
                        <p class="italic text-gray-400">Sin imagen</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- Información adicional fija --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#b40000]">Convencionales</h3>
            <p class="text-gray-600 text-sm mt-2">Para vaciado de elementos estructurales en general. Resistencia desde 100 hasta 350 kg/cm², controlados a 28 días.</p>
        </div>
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#b40000]">Fragua Controlada</h3>
            <p class="text-gray-600 text-sm mt-2">Elaborados según condiciones de obra, con retardo o acelerante de fraguado según necesidad.</p>
        </div>
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#b40000]">Temprana Resistencia</h3>
            <p class="text-gray-600 text-sm mt-2">Para estructuras que requieren habilitación rápida tras vaciado. Control estricto de materiales para desempeño óptimo.</p>
        </div>
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#b40000]">Alta Resistencia</h3>
            <p class="text-gray-600 text-sm mt-2">Resistencia superior a 400 kg/cm². Usado en obras de gran exigencia, pretensado, postensado y estructuras especiales.</p>
        </div>
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#b40000]">Rheoplástico</h3>
            <p class="text-gray-600 text-sm mt-2">Concreto de alta fluidez (slump >8”) ideal para vaciados con refuerzo denso o zonas confinadas.</p>
        </div>
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#b40000]">Lanzado</h3>
            <p class="text-gray-600 text-sm mt-2">Aplicado mediante presión neumática, adherencia y compactación inmediata con aditivos acelerantes.</p>
        </div>
    </div>
</section>

<!-- 🔧 Servicios Complementarios -->
<section class="mb-16">
    <h2 class="text-2xl font-bold text-[#002366] mb-6">Servicios Complementarios</h2>

    {{-- Productos reales desde la base de datos --}}
    @if ($servicios->isEmpty())
        <p class="text-gray-500">Aún no hay productos de esta categoría.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            @foreach ($servicios as $producto)
                <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
                    <h3 class="text-xl font-semibold text-[#b40000] mb-1">{{ $producto->nombre }}</h3>

                    <p class="text-gray-700 text-sm mb-2">{{ Str::limit($producto->descripcion, 100) }}</p>
                    <p class="text-red-600 font-bold text-lg mb-2">S/ {{ number_format($producto->precio, 2) }}</p>
                    @if ($producto->imagen)
                        <img src="{{ asset('storage/' . $producto->imagen) }}" class="w-full h-40 object-cover rounded">
                    @else
                        <p class="italic text-gray-400">Sin imagen</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- Información adicional fija --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#002366]">Venta de Concreto Premezclado</h3>
            <p class="text-gray-600 text-sm mt-2">Concretos de diferentes resistencias y características, controlados en laboratorio y garantizados en obra.</p>
        </div>
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#002366]">Alquiler de Mixer</h3>
            <p class="text-gray-600 text-sm mt-2">Mixers modernos de 8 a 12 m³, disponibles para entrega de concreto premezclado en cualquier punto de la región.</p>
        </div>
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#002366]">Bomba de Concreto</h3>
            <p class="text-gray-600 text-sm mt-2">Servicio de bombeo con pluma y estacionaria, para vaciados en zonas de difícil acceso o altura.</p>
        </div>
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#002366]">Plantas de Concreto</h3>
            <p class="text-gray-600 text-sm mt-2">Plantas móviles automatizadas de 40 a 60 m³/h, destinadas según volumen de vaciado y ubicación de obra.</p>
        </div>
        <div class="bg-white border p-5 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-[#002366]">Laboratorio de Materiales</h3>
            <p class="text-gray-600 text-sm mt-2">Control de calidad y diseños de mezcla personalizados según normas nacionales e internacionales.</p>
        </div>
    </div>
</section>
@endsection
