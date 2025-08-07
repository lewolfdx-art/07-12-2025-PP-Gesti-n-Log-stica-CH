@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div id="fondo-login" class="relative min-h-screen bg-cover bg-center transition-all duration-500"
     style="background-image: url('{{ asset('img/fondo-concretera.jpg') }}');">
    {{-- Capa oscura para mejorar contraste --}}
    <div class="absolute inset-0 bg-black bg-opacity-60 z-0"></div>

    {{-- Contenedor principal con efecto glass --}}
    <div class="relative z-10 flex items-center justify-center min-h-screen px-4">
        <div class="glass p-8 rounded-3xl shadow-lg w-full max-w-sm text-center fade-in relative z-10">
            {{-- Logo --}}
            <div class="flex justify-center mb-6">
                <img src="{{ asset('img/logo1.jpg') }}" alt="Logo Concretera" class="w-32 rounded-lg shadow-md">
            </div>

            {{-- Título con icono --}}
            <h2 class="text-2xl font-extrabold text-white mb-6 flex items-center justify-center gap-2">
                <i class="bi bi-truck-front-fill text-white text-3xl"></i>
                <span class="text-white">Concretera</span><span class="underline text-white">Huancayo</span>
            </h2>

            {{-- Formulario --}}
            <form method="POST" action="{{ route('login') }}" onsubmit="handleLogin(event)" novalidate>
                @csrf

                {{-- Usuario --}}
                <div class="mb-4 text-left">
                    <label for="email" class="block text-white font-semibold mb-1">Usuario</label>
                    <input
                        id="email"
                        name="email"
                        type="text"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Ingresa tu usuario"
                        class="w-full border border-gray-300 p-2 rounded-lg 
                               focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 
                               transition placeholder-gray-500 text-black @error('email') border-red-500 @enderror"
                        aria-describedby="emailHelp"
                    >
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Contraseña --}}
                <div class="mb-6 text-left relative">
                    <label for="password" class="block text-white font-semibold mb-1">Contraseña</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Ingresa tu contraseña"
                        class="w-full border border-gray-300 p-2 pr-10 rounded-lg 
                               focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 
                               transition text-black @error('password') border-red-500 @enderror"
                    >
                    <button
                        type="button"
                        aria-label="Mostrar/Ocultar contraseña"
                        class="absolute right-3 top-2.5 text-gray-400 hover:text-orange-500 focus:outline-none select-none"
                        onclick="togglePassword()"
                        tabindex="-1"
                    >
                        <i id="toggleIcon" class="bi bi-eye-slash text-lg"></i>
                    </button>
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Botón --}}
                <button
                    id="btn-submit"
                    type="submit"
                    class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 rounded-xl shadow transition flex justify-center items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
                >
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Ingresar</span>
                </button>

                {{-- Mostrar error general --}}
                @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
                    <p class="text-red-600 text-center mt-4 text-sm">{{ $errors->first() }}</p>
                @endif
            </form>
        </div>
    </div>

    {{-- Icono ajustes --}}
    <div class="absolute top-4 right-4 z-20">
        <button
            type="button"
            onclick="toggleAdminSettings()"
            class="text-white text-2xl hover:text-orange-400 focus:outline-none"
            aria-label="Abrir ajustes del sistema"
        >
            <i class="bi bi-gear-fill"></i>
        </button>
    </div>

    {{-- Panel Ajustes --}}
    <aside
        id="adminSettings"
        class="hidden absolute top-24 right-4 z-30 w-80 bg-gray-900 bg-opacity-95 text-white rounded-lg shadow-lg overflow-hidden"
        role="region"
        aria-labelledby="adminSettingsLabel"
    >
        <header id="adminSettingsLabel" class="uppercase text-sm font-bold px-4 py-3 border-b border-gray-700 bg-black text-orange-400">
            AJUSTES DEL SISTEMA
        </header>

        {{-- Brillo --}}
        <section class="px-4 py-4 border-b border-gray-700">
            <label for="brilloRange" class="block text-sm font-semibold mb-2">🌞 Brillo</label>
            <input
                id="brilloRange"
                type="range"
                min="30"
                max="100"
                value="100"
                class="w-full accent-orange-500"
                oninput="ajustarBrillo(this.value)"
            >
        </section>

        {{-- Modo Descanso --}}
        <section class="px-4 py-4 border-b border-gray-700">
            <div class="flex justify-between items-center">
                <span class="font-semibold">🌙 Modo Descanso</span>
                <button
                    type="button"
                    class="bg-gray-600 px-3 py-1 rounded hover:bg-orange-600 transition"
                    onclick="toggleDescanso()"
                >
                    Activar/Desactivar
                </button>
            </div>
        </section>

        {{-- Tema Oscuro/Claro --}}
        <section class="px-4 py-4 border-b border-gray-700">
            <div class="flex justify-between items-center">
                <span class="font-semibold">🎨 Tema</span>
                <button
                    type="button"
                    class="bg-gray-600 px-3 py-1 rounded hover:bg-blue-600 transition"
                    onclick="toggleDarkMode()"
                >
                    Oscuro/Claro
                </button>
            </div>
        </section>

        {{-- Modo Privado --}}
        <section class="px-4 py-4 border-b border-gray-700">
            <div class="flex justify-between items-center">
                <span class="font-semibold">🔒 Modo Privado</span>
                <button
                    type="button"
                    class="bg-gray-600 px-3 py-1 rounded hover:bg-red-600 transition"
                    onclick="toggleModoPrivado()"
                >
                    Activar/Desactivar
                </button>
            </div>
        </section>

        {{-- Prueba de Alarma --}}
        <section class="px-4 py-4 border-b border-gray-700">
            <div class="flex justify-between items-center">
                <span class="font-semibold">🔔 Alarma de Seguridad</span>
                <button
                    type="button"
                    class="bg-gray-600 px-3 py-1 rounded hover:bg-yellow-600 transition"
                    onclick="pruebaAlarma()"
                >
                    Probar
                </button>
            </div>
        </section>

        {{-- Cerrar Ajustes --}}
        <div class="text-center py-3">
            <button
                type="button"
                onclick="toggleAdminSettings()"
                class="text-sm text-red-400 hover:text-red-600 focus:outline-none"
            >
                Cerrar Ajustes
            </button>
        </div>
    </aside>
</div>

{{-- ESTILOS EXTRA --}}
<style>
    /* 🌙 Filtro cálido */
    .modo-descanso {
        filter: brightness(85%) sepia(20%) hue-rotate(10deg);
        background-color: #f5f2e9;
    }

    /* 🎨 Tema oscuro */
    .modo-oscuro {
        background-color: #111 !important;
        color: #f5f5f5 !important;
    }
</style>

{{-- SCRIPTS --}}
<script>
    function togglePassword() {
        const input = document.getElementById("password");
        const icon = document.getElementById("toggleIcon");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("bi-eye-slash", "bi-eye");
        } else {
            input.type = "password";
            icon.classList.replace("bi-eye", "bi-eye-slash");
        }
    }

    function handleLogin(event) {
        const btn = document.getElementById('btn-submit');
        btn.innerHTML = '<i class="bi bi-box-arrow-in-right animate-pulse"></i> Ingresando...';
        btn.disabled = true;
    }

    function toggleAdminSettings() {
        document.getElementById('adminSettings').classList.toggle('hidden');
    }

    /* 🌞 Ajustar brillo */
    function ajustarBrillo(valor) {
        const fondo = document.getElementById('fondo-login');
        fondo.style.filter = `brightness(${valor}%)`;
    }

    /* 🌙 Modo Descanso */
    function toggleDescanso() {
        document.body.classList.toggle('modo-descanso');
    }

    /* 🎨 Tema Oscuro/Claro */
    function toggleDarkMode() {
        document.body.classList.toggle('modo-oscuro');
    }

    /* 🔒 Modo Privado */
    function toggleModoPrivado() {
        document.body.classList.toggle('modo-privado');

        if (document.body.classList.contains('modo-privado')) {
            alert('✅ Modo Privado Activado: se bloquean teclas y copiado');

            // Bloquear combinaciones peligrosas
            document.addEventListener('keydown', bloquearTeclas);
            document.addEventListener('contextmenu', bloquearClick);
        } else {
            alert('❌ Modo Privado Desactivado');
            document.removeEventListener('keydown', bloquearTeclas);
            document.removeEventListener('contextmenu', bloquearClick);
        }
    }

    function bloquearTeclas(e) {
        if (e.key === 'PrintScreen' ||
            (e.ctrlKey && (e.key === 'u' || e.key === 'U' || e.key === 'c' || e.key === 'C')) ||
            (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'i'))) {
            e.preventDefault();
            alert('⚠️ Acción bloqueada en modo privado.');
        }
    }

    function bloquearClick(e) {
        e.preventDefault();
        alert('⚠️ Click derecho desactivado en modo privado.');
    }

    /* 🔔 Prueba de Alarma */
    function pruebaAlarma() {
        alert('🚨 Prueba de Alarma de Seguridad: sistema en vigilancia.');
        const audio = new Audio('https://actions.google.com/sounds/v1/alarms/beep_short.ogg');
        audio.play();
    }
</script>
@endsection
