@extends('layouts.app')

@section('title', 'Inicio - Concretera Huancayo')

@section('content')

<!-- Hero principal -->
<section class="text-center mb-16 max-w-4xl mx-auto px-4">
    <h2 class="text-5xl md:text-6xl font-extrabold text-red-700 uppercase leading-snug" data-aos="fade-down">
        Concreto Premezclado de Alta Calidad para Obras y Proyectos
    </h2>
    <p class="mt-6 text-gray-700 text-xl md:text-2xl" data-aos="fade-up">
        Servicio personalizado, plantas móviles automatizadas y estricto control en laboratorio para garantizar
        un concreto resistente, puntual y respetuoso con el medio ambiente.
    </p>
    <a href="{{ url('/contacto') }}"
       class="mt-8 inline-block bg-red-700 text-white font-bold px-10 py-4 rounded shadow-lg hover:bg-red-800 transition"
       data-aos="zoom-in">
        Cotizar Ahora
    </a>
</section>

<!-- Nuestras Operaciones -->
<section class="my-20 max-w-6xl mx-auto px-4">
    <h3 class="text-3xl font-bold text-center mb-10 text-red-700 uppercase" data-aos="fade-up">Nuestras Operaciones</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @php
            $imagenes = [
                ['src' => 'n1c.jpg', 'alt' => 'Planta de concreto', 'titulo' => 'Planta de Concreto', 'desc' => 'Infraestructura moderna para producción eficiente.'],
                ['src' => 'n2c.jpg', 'alt' => 'Camión Mixer', 'titulo' => 'Mixers Modernos', 'desc' => 'Vehículos especializados para entrega precisa.'],
                ['src' => 'n3c.jpg', 'alt' => 'Laboratorio técnico', 'titulo' => 'Laboratorio Técnico', 'desc' => 'Ensayos de calidad y monitoreo de su endurecimiento.'],
                ['src' => 'n4c.jpg', 'alt' => 'Vaciado en obra', 'titulo' => 'Obras de Gran Escala', 'desc' => 'Aplicación eficiente en campo para grandes estructuras.'],
                ['src' => 'n5c.jpg', 'alt' => 'Equipo en obra', 'titulo' => 'Equipo Operativo', 'desc' => 'Personal capacitado en todas las fases del proyecto.'],
            ];
        @endphp
        @foreach ($imagenes as $index => $img)
            <div class="text-center" data-aos="zoom-in" data-aos-delay="{{ 100 + $index * 100 }}">
                <img src="{{ asset('img/' . $img['src']) }}" alt="{{ $img['alt'] }}"
                     class="rounded-lg shadow-lg w-full object-cover h-64 mb-3 hover:scale-105 transition-transform duration-500">
                <h4 class="font-semibold text-blue-900 text-lg">{{ $img['titulo'] }}</h4>
                <p class="text-base text-gray-700">{{ $img['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- Nuestros Beneficios -->
<section class="my-20 max-w-6xl mx-auto px-4">
    <h3 class="text-3xl font-bold text-center mb-10 text-red-700 uppercase" data-aos="fade-up">
        Nuestros Beneficios
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white border border-gray-200 rounded-lg shadow-md p-6 text-center hover:shadow-lg transition" data-aos="fade-up">
            <i class="bi bi-gear-fill text-blue-900 text-5xl mb-4"></i>
            <h4 class="text-2xl font-semibold text-blue-900 mb-3">Plantas Semiutomatizadas</h4>
            <p class="text-gray-600 text-base">
                Producción de 32 a 60 m³/h con plantas móviles según volumen de obra. Control de calidad en laboratorio propio.
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-md p-6 text-center hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="100">
            <i class="bi bi-check-circle-fill text-red-700 text-5xl mb-4"></i>
            <h4 class="text-2xl font-semibold text-red-700 mb-3">Calidad Certificada</h4>
            <p class="text-gray-600 text-base">
                Cumplimos normas nacionales e internacionales (NTP, ASTM). Mezclas personalizadas y asesoría en obra.
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-md p-6 text-center hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="200">
            <i class="bi bi-truck-front-fill text-blue-900 text-5xl mb-4"></i>
            <h4 class="text-2xl font-semibold text-blue-900 mb-3">Flota Moderna</h4>
            <p class="text-gray-600 text-base">
                Mixers de 8 a 12 m³ con mantenimiento preventivo y bombas de concreto pluma y estacionaria.
            </p>
        </div>
    </div>
</section>

<!-- Proyectos recientes -->
<section class="mb-24 max-w-6xl mx-auto px-4">
    <h3 class="text-3xl font-bold text-blue-900 mb-10 text-center" data-aos="fade-up">Proyectos Recientes</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Proyecto 1: Centro de Salud Militar -->
        <div class="bg-white p-6 border-l-4 border-red-700 shadow" data-aos="fade-right">
            <img src="{{ asset('img/militar.png') }}" alt="Centro de Salud Militar N°31"
                 class="w-full h-48 object-cover mb-4 rounded shadow-md">
            <h4 class="font-semibold text-red-700 text-lg">Centro de Salud Militar N°31</h4>
            <p class="text-base text-gray-700">Huancayo – Obra hospitalaria</p>
        </div>

        <!-- Proyecto 2: Canalización del Río Chilca -->
        <div class="bg-white p-6 border-l-4 border-blue-900 shadow" data-aos="fade-left">
            <img src="{{ asset('img/canalizacion.png') }}" alt="Canalización del Río Chilca"
                 class="w-full h-48 object-cover mb-4 rounded shadow-md">
            <h4 class="font-semibold text-blue-900 text-lg">Canalización del Río Chilca</h4>
            <p class="text-base text-gray-700">Tramo Av. Huancavelica – Proyecto hidráulico</p>
        </div>

        <!-- Proyecto 3: Multifamiliar Nature Edge -->
        <div class="bg-white p-6 border-l-4 border-red-700 shadow" data-aos="fade-right">
            <img src="{{ asset('img/nature.png') }}" alt="Multifamiliar Nature Edge"
                 class="w-full h-48 object-cover mb-4 rounded shadow-md">
            <h4 class="font-semibold text-red-700 text-lg">Multifamiliar Nature Edge</h4>
            <p class="text-base text-gray-700">Residencial de 14 pisos – Alcor Inmobiliaria</p>
        </div>

    </div>
</section>


<!-- Segundo botón de CTA Cotizar -->
<section class="bg-blue-900 rounded-xl shadow-inner p-12 text-center text-white mb-24 mx-4" data-aos="fade-up">
    <h4 class="text-2xl md:text-3xl font-semibold mb-4">¿Listo para cotizar tu obra?</h4>
    <p class="text-base max-w-xl mx-auto">
        Realizamos visitas a obras en toda Huancayo. Evaluamos cuántos metros cúbicos requerirá tu techo o proyecto, con asesoría permanente.
    </p>
    <a href="{{ url('/contacto') }}"
       class="mt-6 inline-block bg-red-700 text-white font-bold px-10 py-4 rounded shadow-lg hover:bg-red-800 transition">
        Cotizar Ahora
    </a>
</section>

<!-- Contacto -->
<section class="bg-[#f4f4f4] rounded-xl shadow-inner p-10 mb-24 max-w-5xl mx-auto px-4" data-aos="fade-up">
    <h3 class="text-2xl font-bold text-blue-900 mb-5 text-center">Contáctanos</h3>
    <ul class="space-y-2 text-gray-700 text-base text-center">
        <li><strong>Dirección Planta:</strong>
            <a href="https://www.google.com/maps?q=-12.09486830787549,-75.23452838465744" target="_blank" class="text-blue-600">
                Ver ubicación 
            </a>
        </li>
        <li><strong>Teléfono Fijo:</strong> 064 762805</li>
        <li><strong>Administración:</strong> 957 924 586</li>
        <li><strong>Asesora Comercial:</strong> 982 337 770</li>
        <li><strong>WhatsApp:</strong> +51 982 337 770</li>
        <li><strong>Correo:</strong> <a href="mailto:amgeotop.sac@gmail.com" class="text-blue-600">amgeotop.sac@gmail.com</a></li>
        <li><strong>Horario:</strong> Siempre abierto</li>
    </ul>
</section>

<!-- Redes Sociales Oficiales -->
<section class="bg-white mt-10 max-w-6xl mx-auto px-4 mb-24 text-center" data-aos="fade-up">
    <h3 class="text-2xl md:text-3xl font-bold text-red-700 uppercase mb-6">Síguenos en Redes Sociales</h3>
    <p class="text-gray-700 text-base mb-8 max-w-2xl mx-auto">
        Conoce más sobre nuestras obras, tips de construcción y campañas en nuestras plataformas oficiales.
    </p>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 justify-items-center">
        <a href="https://www.instagram.com/concreterahuancayo/" target="_blank" class="hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('img/instagram.jpg') }}" alt="Instagram Concretera Huancayo"
                 class="w-24 h-24 mx-auto mb-2">
            <p class="text-gray-800 font-medium">@concreterahuancayo</p>
        </a>
        <a href="https://www.facebook.com/ConcreteraHuancayoAreaIngenieriayConstruccion/" target="_blank" class="hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('img/facebook.jpg') }}" alt="Facebook Concretera Huancayo"
                 class="w-24 h-24 mx-auto mb-2">
            <p class="text-gray-800 font-medium">Área Ingeniería y Construcción</p>
        </a>
        <a href="https://www.tiktok.com/@concreterahuancayo1" target="_blank" class="hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('img/tiktok.jpg') }}" alt="TikTok Concretera Huancayo"
                 class="w-24 h-24 mx-auto mb-2">
            <p class="text-gray-800 font-medium">@concreterahuancayo1</p>
        </a>
    </div>
</section>

@endsection
