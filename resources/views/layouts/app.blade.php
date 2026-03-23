<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>@yield('title', 'Concretera Huancayo')</title>

    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            color: #111;
        }

        .logo-title span:first-child {
            color: #b40000;
        }

        .logo-title span:last-child {
            color: #ffffff;
        }

        .btn-rojo {
            background-color: #b40000;
            color: white;
            padding: 0.35rem 0.9rem; /* ← más pequeño y ajustado */
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem; /* ← fuente más pequeña para no romper */
            transition: background 0.3s ease, transform 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            white-space: nowrap;
            margin-left: 0.5rem; /* ← pequeño espacio a la izquierda */
        }

        .btn-rojo:hover {
            background-color: #8d0000;
            transform: scale(1.05);
        }

        .btn-azul {
            background-color: #002366;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-azul:hover {
            background-color: #001a4d;
            transform: scale(1.02);
        }

        .btn-gris {
            background-color: #6c757d;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-gris:hover {
            background-color: #565e64;
            transform: scale(1.02);
        }

        .nav-link {
            color: #ffffff;
            margin: 0 0.8rem; /* ← margen más pequeño para que quepa mejor */
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 1.1rem; /* ← un poco más pequeño para zoom 90% */
        }

        .nav-link:hover {
            color: #ffcccc;
            text-decoration: underline;
        }

        .content-box {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 2rem;
        }

        footer {
            background-color: #002366;
            color: #ffffff;
        }

        footer a {
            color: #ffffff;
            text-decoration: underline;
        }

        footer a:hover {
            color: #b40000;
        }

        /* Ajuste para pantallas pequeñas / zoom 90% */
        @media (max-width: 1024px) {
            .nav-link {
                font-size: 1rem;
                margin: 0 0.5rem;
            }
            .btn-rojo {
                font-size: 0.85rem;
                padding: 0.3rem 0.8rem;
            }
        }
    </style>

    @yield('styles')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body>

    <!-- Header -->
    <header style="background-color: #002366;" class="py-6 shadow-lg">
        <div class="flex flex-col md:flex-row items-center justify-between px-4">

            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('img/logo1.jpg') }}" alt="Logo Concretera Huancayo" class="w-16 h-16 object-contain">
                <div class="text-3xl font-extrabold uppercase tracking-wide logo-title">
                    <span>Concretera</span> <span>Huancayo</span>
                </div>
            </a>

            <!-- Navegación -->
            <nav class="mt-4 md:mt-0 text-center md:text-right text-sm flex flex-wrap justify-center md:justify-end items-center gap-3 md:gap-4">
                <a href="{{ url('/') }}" class="nav-link inline-block">Inicio</a>
                <a href="{{ url('/nosotros') }}" class="nav-link inline-block">Nosotros</a>
                <a href="{{ url('/productos') }}" class="nav-link inline-block">Productos</a>

                <!-- Sostenibilidad desplegable -->
                <div x-data="{ open: false }" class="relative" @mouseleave="open = false">
                    <button @mouseenter="open = true" class="nav-link inline-block">Sostenibilidad</button>
                    <div x-show="open" x-transition
                        class="absolute mt-2 bg-white border border-gray-200 rounded-lg shadow-lg text-left z-50 w-48"
                        @mouseenter="open = true" @mouseleave="open = false">
                        <a href="{{ url('/sostenibilidad') }}"
                           class="block px-4 py-2 text-gray-800 hover:bg-gray-100 hover:text-red-700 transition">Políticas</a>
                        <a href="{{ url('/experiencia') }}"
                           class="block px-4 py-2 text-gray-800 hover:bg-gray-100 hover:text-red-700 transition">Experiencia</a>
                        <a href="{{ url('/concretips') }}"
                           class="block px-4 py-2 text-gray-800 hover:bg-gray-100 hover:text-red-700 transition">Tips</a>
                    </div>
                </div>

                <a href="{{ url('/contacto') }}" class="nav-link inline-block">Contacto</a>
                <a href="{{ url('/libro-reclamaciones') }}" class="nav-link inline-block">Libro de Reclamaciones</a>

                <!-- Botón Login (ahora bien alineado al lado de "Libro de Reclamaciones") -->
                @guest
                    <a href="{{ url('/login') }}" class="btn-rojo inline-block text-sm">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                @else
                    <a href="{{ route('logout') }}" class="btn-gris inline-block text-sm"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                @endguest
            </nav>
        </div>
    </header>

    <!-- Contenido principal -->
    <main class="w-full px-0 py-10">
        <div class="content-box mx-auto max-w-7xl">
            @yield('content')
        </div>
    </main>

<!-- Footer -->
<footer class="pt-10 pb-6 px-6 mt-10 text-sm">
    <div class="grid md:grid-cols-3 gap-6 text-white">

        <!-- Oficina Administrativa -->
        <div>
            <h4 class="text-lg font-bold mb-2 text-[#ffcc00]">Oficina Administrativa</h4>
            <p><strong>Ubicación de oficina:</strong> 
                <a href="https://www.google.com/maps?q=Pasaje+Miraflores+12003,+Huancayo+12731" target="_blank" class="underline text-blue-300">
                    Ver en Google Maps
                </a>
            </p>
            <p><strong>Dirección:</strong> Pasaje Miraflores, 12003 – Huancayo</p>
            <p><strong>Teléfono:</strong> 064 762805</p>
            <p><strong>Celular:</strong> 925 091 695</p>
            <p><strong>Email:</strong> <a href="mailto:amgeotop.sac@gmail.com" class="underline">amgeotop.sac@gmail.com</a></p>
        </div>

        <!-- Planta de Producción -->
        <div>
            <h4 class="text-lg font-bold mb-2 text-[#ffcc00]">Planta de Producción</h4>
            <p><strong>Ubicación de planta:</strong> 
                <a href="https://www.google.com/maps?q=-12.09486830787549,-75.23452838465744" target="_blank" class="underline text-blue-300">
                    Ver en Google Maps
                </a>
            </p>
            <p><strong>WhatsApp:</strong> +51 982 337 770</p>
        </div>

        <!-- Atención al Cliente -->
        <div>
            <h4 class="text-lg font-bold mb-2 text-[#ffcc00]">Atención al Cliente</h4>
            <p>Lunes a Sábado: 8:00 a.m. – 6:00 p.m.</p>
            <p>Domingos: Atención previa coordinación</p>
            <p><strong>Asesora Comercial:</strong> 982 337 770</p>
        </div>
    </div>

    <div class="text-center mt-8 border-t pt-4 border-white/30">
        © {{ date('Y') }} Concretera Huancayo. Todos los derechos reservados.
    </div>
</footer>

@yield('scripts')
</body>
</html>