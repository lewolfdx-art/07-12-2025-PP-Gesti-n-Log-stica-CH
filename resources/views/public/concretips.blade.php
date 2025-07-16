@extends('layouts.app')

@section('title', 'Concretips - Buenas Prácticas con Concreto Premezclado')

@section('content')
<div class="max-w-6xl mx-auto px-4">

    <!-- Título principal -->
    <h2 class="text-4xl font-extrabold text-blue-900 mb-12 text-center uppercase" data-aos="fade-down">
        Recomendaciones Técnicas para Construcción con Concreto Premezclado
    </h2>

    <!-- Uso de materiales certificados -->
    <section class="grid md:grid-cols-2 gap-6 items-center mb-16" data-aos="fade-up">
        <div>
            <img src="{{ asset('img/materiales-certificados.jpg') }}" alt="Materiales certificados"
                 class="rounded-lg shadow-lg object-cover w-full h-64">
        </div>
        <div>
            <h3 class="text-xl font-bold text-red-700 mb-2">Uso de materiales certificados</h3>
            <p class="text-gray-700 text-sm leading-relaxed">
                La calidad de una estructura depende directamente de los insumos utilizados.
                Todos los materiales deben cumplir con normativas técnicas: ASTM, NTP, ACI e INACAL.
                El cemento debe almacenarse en condiciones secas y ventiladas para evitar su degradación.
            </p>
            <p class="mt-2 text-gray-700 text-sm">
                En regiones como la sierra y selva del Perú, se recomienda el uso de Cemento Tipo V o HS,
                ideales para suelos agresivos y obras de alta exigencia estructural.
            </p>
        </div>
    </section>

    <!-- Control del tiempo de vida del concreto fresco -->
    <section class="grid md:grid-cols-2 gap-6 items-center mb-16" data-aos="fade-up">
        <div class="order-2 md:order-1">
            <h3 class="text-xl font-bold text-blue-900 mb-2">Control del tiempo de vida del concreto fresco</h3>
            <p class="text-gray-700 text-sm leading-relaxed">
                El concreto premezclado tiene un periodo de trabajabilidad de 90-150 minutos. 
                En climas cálidos este tiempo se reduce. Es clave coordinar adecuadamente la logística
                y evitar añadir agua en obra sin supervisión. Si es necesario, usar aditivos plastificantes.
            </p>
        </div>
        <div class="order-1 md:order-2">
            <img src="{{ asset('img/control-tiempo.jpg') }}" alt="Control de tiempo del concreto"
                 class="rounded-lg shadow-lg object-cover w-full h-64">
        </div>
    </section>

    <!-- Control de calidad técnico en obra -->
    <section class="grid md:grid-cols-2 gap-6 items-center mb-16" data-aos="fade-up">
        <div>
            <img src="{{ asset('img/control-calidad-obra.jpg') }}" alt="Control de calidad técnico"
                 class="rounded-lg shadow-lg object-cover w-full h-64">
        </div>
        <div>
            <h3 class="text-xl font-bold text-red-700 mb-2">Control de calidad técnico en obra</h3>
            <p class="text-gray-700 text-sm leading-relaxed">
                Toda recepción de concreto debe incluir:
            </p>
            <ul class="list-disc list-inside mt-2 text-sm text-gray-700">
                <li>Slump test según ASTM C143 / NTP 339.034</li>
                <li>Moldeo de probetas cilíndricas (15x30 cm)</li>
                <li>Registro de temperatura y tiempos de descarga</li>
                <li>Guías firmadas por el residente de obra</li>
            </ul>
        </div>
    </section>

    <!-- Diseño óptimo de mezcla según estructura -->
    <section class="grid md:grid-cols-2 gap-6 items-center mb-16" data-aos="fade-up">
        <div class="order-2 md:order-1">
            <h3 class="text-xl font-bold text-blue-900 mb-2">Diseño óptimo de mezcla según estructura</h3>
            <p class="text-gray-700 text-sm leading-relaxed">
                Cada componente requiere diferentes resistencias. El proveedor debe entregar diseño de mezcla certificado, indicando:
            </p>
            <ul class="list-disc list-inside mt-2 text-sm text-gray-700">
                <li>Resistencia f'c requerida (210, 280, 350 kg/cm²)</li>
                <li>Relación agua/cemento adecuada</li>
                <li>Tipo de aditivos</li>
                <li>Proporciones por m³ y tolerancias</li>
            </ul>
        </div>
        <div class="order-1 md:order-2">
            <img src="{{ asset('img/diseno-mezcla.jpg') }}" alt="Diseño óptimo de mezcla"
                 class="rounded-lg shadow-lg object-cover w-full h-64">
        </div>
    </section>

    <!-- Preparación de la obra antes del vaciado -->
    <section class="grid md:grid-cols-2 gap-6 items-center mb-16" data-aos="fade-up">
        <div>
            <img src="{{ asset('img/preparacion-obra.jpg') }}" alt="Preparación de la obra"
                 class="rounded-lg shadow-lg object-cover w-full h-64">
        </div>
        <div>
            <h3 class="text-xl font-bold text-red-700 mb-2">Preparación de la obra antes del vaciado</h3>
            <ul class="list-disc list-inside text-sm text-gray-700">
                <li>Encofrados limpios, firmes y con desencofrante</li>
                <li>Armaduras limpias y bien posicionadas</li>
                <li>Niveles, alineamientos y vibradores listos</li>
                <li>Humedecer encofrado previo al vaciado</li>
            </ul>
        </div>
    </section>

    <!-- Curado correcto del concreto -->
    <section class="grid md:grid-cols-2 gap-6 items-center mb-16" data-aos="fade-up">
        <div class="order-2 md:order-1">
            <h3 class="text-xl font-bold text-blue-900 mb-2">Curado correcto del concreto</h3>
            <p class="text-gray-700 text-sm leading-relaxed">
                El curado debe iniciarse dentro de las primeras 2 horas post vaciado, manteniendo el concreto húmedo mínimo 7 días (ideal 14). 
                Técnicas: agua encharcada, lonas húmedas o membranas. Evitar sol directo, viento o heladas las primeras 48 horas.
            </p>
        </div>
        <div class="order-1 md:order-2">
            <img src="{{ asset('img/curado-concreto.jpg') }}" alt="Curado del concreto"
                 class="rounded-lg shadow-lg object-cover w-full h-64">
        </div>
    </section>

    <!-- Documentación y trazabilidad del concreto -->
    <section class="grid md:grid-cols-2 gap-6 items-center mb-16" data-aos="fade-up">
        <div>
            <img src="{{ asset('img/trazabilidad.jpg') }}" alt="Trazabilidad del concreto"
                 class="rounded-lg shadow-lg object-cover w-full h-64">
        </div>
        <div>
            <h3 class="text-xl font-bold text-red-700 mb-2">Documentación y trazabilidad del concreto</h3>
            <p class="text-gray-700 text-sm leading-relaxed">
                Cada entrega debe incluir:
            </p>
            <ul class="list-disc list-inside mt-2 text-sm text-gray-700">
                <li>Fecha y hora de carga y despacho</li>
                <li>Volumen solicitado y entregado</li>
                <li>Tipo de mezcla, resistencia, aditivos</li>
                <li>Proyecto, ubicación y firma del residente</li>
            </ul>
            <p class="mt-2 text-sm text-gray-700">
                Esta trazabilidad es vital para auditorías, fiscalización y como respaldo técnico.
            </p>
        </div>
    </section>

</div>
@endsection
