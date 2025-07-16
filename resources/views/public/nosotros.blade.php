@extends('layouts.app')

@section('title', 'Nosotros - Concretera Huancayo')

@section('content')
<div class="max-w-6xl mx-auto px-4">

    <!-- Quiénes Somos -->
    <section class="mb-16">
        <div class="grid md:grid-cols-2 gap-6 items-center">
            <div data-aos="fade-right">
                <h2 class="text-4xl font-extrabold text-blue-900 mb-6 uppercase">Quiénes Somos</h2>
                <p class="text-gray-700 leading-relaxed text-lg">
                    Somos una <strong class="text-red-700">empresa peruana</strong> con base en Huancayo, especializada en la <strong>producción de concreto premezclado</strong>,
                    servicios de <strong>ingeniería y construcción</strong>. Contamos con una planta automatizada, laboratorio técnico propio y una flota moderna, 
                    lo que nos permite operar con altos estándares de <strong>calidad, seguridad y sostenibilidad</strong>.
                </p>
            </div>
            <div data-aos="fade-left">
                <img src="{{ asset('img/equipo-nosotros.jpg') }}" alt="Equipo Concretera Huancayo"
                     class="rounded-lg shadow-lg w-full h-64 object-cover">
            </div>
        </div>
    </section>

    <!-- Misión y Visión -->
    <section class="mb-16 grid md:grid-cols-2 gap-8">
        <div data-aos="fade-up">
            <h3 class="text-2xl font-bold text-red-700 mb-2">Misión</h3>
            <p class="text-gray-700 leading-relaxed">
                Proveer soluciones de concreto premezclado confiables y eficientes, mediante el uso de tecnología automatizada, personal calificado
                y un fuerte compromiso con la <strong>sostenibilidad</strong>, <strong>seguridad</strong> y <strong>responsabilidad social</strong>.
            </p>
            <img src="{{ asset('img/mision.jpg') }}" alt="Misión"
                 class="mt-4 rounded shadow-md w-full h-56 object-cover">
        </div>

        <div data-aos="fade-up" data-aos-delay="100">
            <h3 class="text-2xl font-bold text-blue-900 mb-2">Visión</h3>
            <p class="text-gray-700 leading-relaxed">
                Ser reconocidos como <strong>líderes en concreto premezclado</strong> en la región centro del Perú para el año 2028, 
                consolidando nuestra presencia mediante la innovación constante, alianzas estratégicas y ampliación de cobertura operativa.
            </p>
            <img src="{{ asset('img/vision.jpg') }}" alt="Visión"
                 class="mt-4 rounded shadow-md w-full h-56 object-cover">
        </div>
    </section>

    <!-- Valores -->
    <section class="bg-white p-6 rounded-xl shadow-md mb-16" data-aos="fade-up">
        <h3 class="text-2xl font-bold text-red-700 mb-6 text-center uppercase">Nuestros Valores</h3>
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <ul class="list-disc list-inside text-gray-700 space-y-2 text-lg">
                <li>Calidad</li>
                <li>Confianza</li>
                <li>Innovación</li>
                <li>Seguridad</li>
                <li>Respeto</li>
                <li>Responsabilidad</li>
                <li>Trabajo en equipo</li>
                <li>Compromiso comunitario</li>
            </ul>
            <img src="{{ asset('img/valores.jpg') }}" alt="Valores Concretera"
                 class="rounded-lg shadow-md w-full h-64 object-cover">
        </div>
    </section>

    <!-- Actividad Principal -->
    <section class="mb-20" data-aos="fade-up">
        <h3 class="text-2xl font-bold text-blue-900 mb-4 text-center uppercase">Actividad Principal</h3>
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <img src="{{ asset('img/actividad.jpg') }}" alt="Actividad principal"
                 class="rounded-lg shadow-md w-full h-64 object-cover">
            <p class="text-gray-700 text-lg leading-relaxed">
                Nuestra actividad principal es el <strong>abastecimiento de concreto premezclado</strong>, utilizando tecnología moderna y procesos certificados bajo normas NTP y ASTM.
                Operamos con <strong>plantas móviles automatizadas</strong> que optimizan la producción según demanda, 
                asegurando puntualidad, calidad y eficiencia en cada entrega. Además, brindamos soporte técnico en obra y asesoría integral.
            </p>
        </div>
    </section>

    <!-- Organigrama -->
    <section class="mb-20 text-center" data-aos="fade-up">
        <h3 class="text-2xl font-bold text-red-700 mb-6 uppercase">Nuestro Organigrama</h3>
        <img src="{{ asset('img/orng.jpg') }}" alt="Organigrama Concretera Huancayo"
             class="mx-auto rounded-lg shadow-md max-w-4xl w-full object-contain">
    </section>

</div>
@endsection

