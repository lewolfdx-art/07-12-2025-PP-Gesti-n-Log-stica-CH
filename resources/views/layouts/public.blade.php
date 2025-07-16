<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>@yield('title', 'Concretera Huancayo')</title>

    <!-- Tailwind CSS -->
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">

    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Estilo institucional -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
            color: #111;
        }

        header {
            background-color: #002366;
            color: white;
            padding: 2rem 0;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
        }

        .logo-container img {
            height: 100px;
        }

        .logo-title {
            font-size: 3rem; /* Más grande aún */
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.2;
        }

        .logo-title span:first-child {
            color: #b40000;
        }

        .logo-title span:last-child {
            color: #ffffff;
        }

        nav {
            margin-top: 1.5rem;
        }

        nav a {
            font-size: 1.25rem; /* ⬆️ Más grande el texto */
            font-weight: 600;
            color: white;
            padding: 0.75rem 1rem;
            display: inline-block;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #facc15;
        }

        footer {
            background-color: #111;
            color: #ffffff;
            padding: 1rem;
            text-align: center;
            font-size: 0.95rem;
        }

        .container-box {
            background-color: #f9f9f9;
            border: 1px solid #e5e7eb;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <!-- Header institucional con logo -->
    <header>
        <div class="logo-container mb-4">
            <img src="{{ asset('img/logo1.jpg') }}" alt="Logo Concretera Huancayo">
            <h1 class="logo-title tracking-wide">
                <span>CONCRETERA</span><br><span>HUANCAYO</span>
            </h1>
        </div>

        <nav class="text-center space-x-6">
            <a href="{{ url('/') }}">Inicio</a>
            <a href="{{ url('/nosotros') }}">Nosotros</a>
            <a href="{{ url('/productos') }}">Productos</a>
            <a href="{{ url('/sostenibilidad') }}">Sostenibilidad</a>
            <a href="{{ url('/concretips') }}">Concretips</a>
            <a href="{{ url('/contacto') }}">Contacto</a>
            <a href="{{ url('/libro-reclamaciones') }}">Libro de Reclamaciones</a>
        </nav>
    </header>

    <!-- Contenido principal -->
    <main class="container mx-auto p-6">
        <div class="container-box">
            @yield('content')
        </div>
    </main>

    <!-- Footer institucional -->
    <footer class="text-center text-white bg-[#111] py-6 text-sm">
        <p>© {{ date('Y') }} - Concretera Huancayo. Todos los derechos reservados.</p>
        <p class="mt-1">Planta: <a href="https://www.google.com/maps?q=-12.09486830787549,-75.23452838465744" target="_blank" class="underline text-blue-400">WQ38+W57, Huamancaca 12425</a></p>
        <p class="mt-1">Cel: 957 924 586 · WhatsApp: 982 337 770 · Email: <a href="mailto:amgeotop.sac@gmail.com" class="underline text-blue-400">amgeotop.sac@gmail.com</a></p>
    </footer>


    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>
</html>
