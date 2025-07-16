@extends('layouts.app')

@section('title', 'Inicio - Concretera Huancayo')

@section('content')
    <!-- Hero principal -->
    <div class="text-center mb-14">
        <h2 class="text-4xl md:text-5xl font-extrabold text-red-700 uppercase leading-snug">
            Concreto Premezclado de Alta Calidad para Obras y Proyectos
        </h2>
        <p class="mt-4 text-gray-700 text-lg md:text-xl max-w-3xl mx-auto">
            Servicio personalizado, plantas móviles automatizadas y estricto control en laboratorio para garantizar 
            un concreto resistente, puntual y respetuoso con el medio ambiente.
        </p>
        <!-- Botón eliminado -->
    </div>

    <!-- Beneficios -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <div class="bg-white border border-gray-200 rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
            <i class="bi bi-gear-fill text-blue-900 text-4xl mb-3"></i>
            <h3 class="text-xl font-semibold text-blue-900 mb-2">Plantas Automatizadas</h3>
            <p class="text-gray-600 text-sm">
                Producción de 40 a 60 m³/h con plantas móviles según volumen de obra. Control de calidad en laboratorio propio.
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
            <i class="bi bi-check-circle-fill text-red-700 text-4xl mb-3"></i>
            <h3 class="text-xl font-semibold text-red-700 mb-2">Calidad Certificada</h3>
            <p class="text-gray-600 text-sm">
                Cumplimos normas nacionales e internacionales (NTP, ASTM). Mezclas personalizadas y asesoría en obra.
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
            <i class="bi bi-truck-front-fill text-blue-900 text-4xl mb-3"></i>
            <h3 class="text-xl font-semibold text-blue-900 mb-2">Flota Moderna</h3>
            <p class="text-gray-600 text-sm">
                Mixers de 8 a 12 m³ con mantenimiento preventivo y bombas de concreto pluma y estacionaria.
            </p>
        </div>
    </section>

    <!-- Proyectos destacados reales -->
    <section class="mb-16">
        <h3 class="text-2xl font-bold text-blue-900 mb-6 text-center">Proyectos Recientes</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-5 border-l-4 border-red-700 shadow">
                <h4 class="font-semibold text-red-700">Centro de Salud Militar N°31</h4>
                <p class="text-sm text-gray-700">Huancayo – Obra hospitalaria</p>
            </div>
            <div class="bg-white p-5 border-l-4 border-blue-900 shadow">
                <h4 class="font-semibold text-blue-900">Canalización del Río Chilca</h4>
                <p class="text-sm text-gray-700">Tramo Av. Huancavelica – Proyecto hidráulico</p>
            </div>
            <div class="bg-white p-5 border-l-4 border-red-700 shadow">
                <h4 class="font-semibold text-red-700">Multifamiliar Nature Edge</h4>
                <p class="text-sm text-gray-700">Residencial de 14 pisos – Alcor Inmobiliaria</p>
            </div>
            <div class="bg-white p-5 border-l-4 border-blue-900 shadow">
                <h4 class="font-semibold text-blue-900">Canalización Río Chilca Jr. Libertad</h4>
                <p class="text-sm text-gray-700">Obra hidráulica – Chilca</p>
            </div>
        </div>
    </section>

    <!-- Información de contacto -->
    <section class="bg-[#f4f4f4] rounded-xl shadow-inner p-8 mb-16">
        <h3 class="text-2xl font-bold text-blue-900 mb-4 text-center">Contáctanos</h3>
        <ul class="space-y-2 text-gray-700 text-base text-center">
            <li><strong>Dirección:</strong> Pasaje Miraflores, 12003 – Huancayo</li>
            <li><strong>Celular:</strong> 925 091 695</li>
            <li><strong>WhatsApp:</strong> +51 982 337 770</li>
            <li><strong>Correo:</strong> <a href="mailto:amgeotop.sac@gmail.com" class="text-blue-600">amgeotop.sac@gmail.com</a></li>
            <li><strong>Ubicación:</strong> 
                <a href="https://maps.app.goo.gl/siBgExfsJjmuZsqM7?g_st=aw" target="_blank" class="text-blue-600">Ver en Google Maps</a>
            </li>
            <li><strong>Horario:</strong> Siempre abierto</li>
        </ul>
    </section>

    <!-- CTA Cotizar -->
    <section class="bg-blue-900 rounded-xl shadow-inner p-8 text-center text-white">
        <h4 class="text-xl md:text-2xl font-semibold mb-3">¿Listo para cotizar tu obra?</h4>
        <p class="text-sm max-w-xl mx-auto">
            Realizamos visitas a obras en toda Huancayo. Evaluamos cuántos metros cúbicos requerirá tu techo o proyecto, con asesoría permanente.
        </p>
        <a href="{{ url('/contacto') }}"
           class="mt-5 inline-block bg-red-700 text-white font-bold px-8 py-3 rounded shadow-lg hover:bg-red-800 transition">
            Cotizar Ahora
        </a>
    </section>
@endsection
