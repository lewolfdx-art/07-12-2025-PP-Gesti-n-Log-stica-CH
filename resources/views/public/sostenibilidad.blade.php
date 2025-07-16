@extends('layouts.app')

@section('title', 'Sostenibilidad')

@section('content')
<div class="max-w-7xl mx-auto px-4">

    <!-- Encabezado general -->
    <section class="text-center mb-12" data-aos="fade-down">
        <h2 class="text-4xl font-extrabold text-blue-900 mb-6 uppercase">
            Compromiso con la Sostenibilidad
        </h2>
        <img src="{{ asset('img/sostenibilidad.jpg') }}" alt="Sostenibilidad Concretera Huancayo"
             class="mx-auto rounded-lg shadow-md max-w-3xl w-full object-cover mb-6" data-aos="zoom-in">
        <p class="text-gray-700 text-lg leading-relaxed max-w-4xl mx-auto">
            En <strong>Concretera Huancayo</strong> integramos la sostenibilidad como un eje estratégico que atraviesa nuestras operaciones, productos y cultura organizacional.
            Asumimos una gestión empresarial responsable, alineada con los Objetivos de Desarrollo Sostenible (ODS) y los estándares internacionales como ISO 14001,
            priorizando la protección del medio ambiente, la seguridad y salud ocupacional, y el desarrollo social de nuestra comunidad.
        </p>
    </section>

    <!-- Secciones de políticas -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16 text-gray-800 text-base leading-relaxed">

        <!-- Política Ambiental -->
        <div class="bg-white rounded-lg shadow-lg border border-gray-200 overflow-hidden" data-aos="fade-up">
            <img src="{{ asset('img/politica-ambiental.jpg') }}" alt="Política Ambiental"
                 class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-red-700 mb-3">Política Ambiental</h3>
                <ul class="list-disc list-inside space-y-2 text-sm">
                    <li>Monitoreo constante de emisiones en nuestras plantas.</li>
                    <li>Reciclaje de agua industrial y residuos sólidos no peligrosos.</li>
                    <li>Reducción del consumo de energía mediante sistemas eficientes.</li>
                    <li>Cumplimiento de la legislación ambiental peruana e internacional.</li>
                </ul>
            </div>
        </div>

        <!-- Seguridad y Salud Ocupacional -->
        <div class="bg-white rounded-lg shadow-lg border border-gray-200 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
            <img src="{{ asset('img/seguridad-salud.jpg') }}" alt="Seguridad y Salud Ocupacional"
                 class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-blue-900 mb-3">Seguridad y Salud Ocupacional</h3>
                <ul class="list-disc list-inside space-y-2 text-sm">
                    <li>Capacitación constante en seguridad y respuesta a emergencias.</li>
                    <li>Entrega de EPP certificados y campañas de prevención.</li>
                    <li>Protocolos de inspección y control en planta y obras.</li>
                    <li>Política de cero accidentes y cultura de autocuidado.</li>
                </ul>
            </div>
        </div>

        <!-- Responsabilidad Social -->
        <div class="bg-white rounded-lg shadow-lg border border-gray-200 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
            <img src="{{ asset('img/responsabilidad-social.jpg') }}" alt="Responsabilidad Social"
                 class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-red-700 mb-3">Responsabilidad Social</h3>
                <ul class="list-disc list-inside space-y-2 text-sm">
                    <li>Fomento de empleo local y formación técnica juvenil.</li>
                    <li>Donación de concreto para obras comunitarias.</li>
                    <li>Campañas de arborización y cultura ambiental.</li>
                    <li>Participación activa en ferias, charlas y actividades deportivas.</li>
                </ul>
            </div>
        </div>

    </section>

    <!-- Seguridad en el Trabajo -->
    <section class="my-20 max-w-6xl mx-auto px-4" data-aos="fade-up">
        <h3 class="text-3xl font-bold text-center mb-8 text-red-700 uppercase">Seguridad en el Trabajo</h3>

        <p class="text-lg text-gray-700 mb-6 text-center">
            Nuestra concretera prioriza la seguridad del personal y del cliente, aplicando protocolos estrictos
            con Equipos de Protección Personal (EPP) y lineamientos de seguridad en obra.
        </p>

        <div class="grid md:grid-cols-2 gap-10">
            <div>
                <h4 class="text-xl font-semibold text-blue-900 mb-3">Equipos de Protección Personal (EPP)</h4>
                <ul class="list-disc list-inside text-gray-700 space-y-1">
                    <li>Casco</li>
                    <li>Mascarilla de polvo</li>
                    <li>Respirador</li>
                    <li>Botas de seguridad</li>
                    <li>Chaleco reflectante</li>
                    <li>Guantes de alto voltaje</li>
                    <li>Guantes anti eléctrico</li>
                    <li>Arnés de seguridad</li>
                </ul>
            </div>
            <div>
                <h4 class="text-xl font-semibold text-blue-900 mb-3">Otros Protocolos</h4>
                <ul class="list-disc list-inside text-gray-700 space-y-1">
                    <li>Organización de la seguridad del equipo de trabajo</li>
                    <li>Constatar los programas de trabajo</li>
                    <li>Uso de línea de vida en vigas mayores a 1.5 m</li>
                    <li>Mejor implementación continua de medidas</li>
                    <li>Capacitación con videos de fuentes confiables</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Submódulos futuros -->
    <section class="bg-blue-50 p-8 rounded-xl shadow-inner max-w-6xl mx-auto mb-16" data-aos="fade-up">
        <h3 class="text-2xl font-bold text-blue-900 mb-6 uppercase text-center">Submódulos de Gestión de Seguridad (ERP)</h3>
        <ul class="grid md:grid-cols-3 gap-6 text-gray-800 text-base list-disc list-inside">
            <li><strong>Capacitaciones:</strong> Registro de asistencia y evaluación de entrenamientos en seguridad.</li>
            <li><strong>EPP Entregado:</strong> Control de equipos de protección entregados a cada empleado.</li>
            <li><strong>Protocolos por Área:</strong> Manuales y procedimientos de seguridad específicos por zona de trabajo.</li>
        </ul>
    </section>

    <!-- Recursos de aprendizaje y normativas -->
    <section class="bg-white border-t pt-12 max-w-5xl mx-auto text-center text-gray-700 text-base mb-24" data-aos="fade-up">
        <h3 class="text-2xl font-bold text-red-700 mb-4 uppercase">Recursos Académicos y Normativos</h3>
        <p class="mb-2">
            📘 <strong>Curso:</strong> Tecnologías de Concreto y Mezclas - ACI – UNCP <br>
            <span class="text-sm">Fuente: Universidad Nacional del Centro del Perú (UNCP)</span><br>
            🔗 <a href="https://www.youtube.com/watch?v=AhUzYBjryV8" target="_blank" class="text-blue-600 underline hover:text-blue-800">Ver Curso en YouTube</a>
        </p>
        <p>
            📄 <strong>Norma Técnica E.060 – Concreto Armado</strong><br>
            <span class="text-sm">Fuente: Colegio de Ingenieros del Perú (CIP)</span><br>
            🔗 <a href="https://www.cip.org.pe/publicaciones/2021/enero/portal/e.060-concreto-armado-sencico.pdf" target="_blank" class="text-blue-600 underline hover:text-blue-800">
                Descargar PDF Oficial
            </a>
        </p>
    </section>

</div>
@endsection
