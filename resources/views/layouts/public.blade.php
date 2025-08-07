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

    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
            color: #111;
            transform: scale(1.25);
            transform-origin: top left;
            width: 80%;
        }

        main {
            flex: 1;
            width: 100%;
            margin: 0;
            padding: 0;
            background-color: white;
        }

        header {
            background-color: #002366;
            color: white;
            padding: 2rem 0;
            width: 100%;
        }

        nav {
            margin-top: 1.5rem;
        }
        nav a {
            font-size: 1.25rem;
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
            width: 100%;
        }

        /* Caja sin bordes ni sombras */
        .container-box {
            background-color: white;
            width: 100%;
            border: none;
            border-radius: 0;
            box-shadow: none;
            padding: 2rem;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo-container mb-4 flex justify-center items-center gap-6">
            <img src="{{ asset('img/logo1.jpg') }}" alt="Logo Concretera Huancayo" style="height: 100px;">
            <h1 class="logo-title text-5xl font-bold uppercase leading-tight">
                <span style="color:#b40000;">CONCRETERA</span><br>
                <span style="color:white;">HUANCAYO</span>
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

    <!-- MAIN con container-box ancho completo -->
    <main class="flex-1 bg-white p-0">
        <div class="container-box">
            @yield('content')
        </div>
    </main>

    <footer>
        <p>© {{ date('Y') }} - Concretera Huancayo. Todos los derechos reservados.</p>
        <p class="mt-1">
            Planta:
            <a href="https://www.google.com/maps?q=-12.09486830787549,-75.23452838465744"
               target="_blank" class="underline text-blue-400">
               WQ38+W57, Huamancaca 12425
            </a>
        </p>
        <p class="mt-1">Cel: 957 924 586 · WhatsApp: 982 337 770 · Email:
            <a href="mailto:amgeotop.sac@gmail.com" class="underline text-blue-400">
                amgeotop.sac@gmail.com
            </a>
        </p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>
</html>
