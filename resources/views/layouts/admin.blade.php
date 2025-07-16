<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>@yield('title', 'Panel | Concretera Huancayo')</title>

    <!-- Tailwind CSS -->
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f2f2;
        }

        .admin-link {
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-weight: 500;
        }

        .admin-link:hover {
            background-color: #a80000;
            transform: scale(1.05);
        }

        .btn-rojo {
            background: linear-gradient(to right, #b40000, #d40000);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-rojo:hover {
            background: linear-gradient(to right, #8c0000, #b40000);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        }

        .btn-azul {
            background: #002366;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-azul:hover {
            background: #00194d;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        }

        .btn-gris {
            background: #e5e7eb;
            color: #374151;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-gris:hover {
            background: #d1d5db;
            transform: translateY(-1px);
        }

        .navbar {
            background: linear-gradient(to right, #8c0000, #b40000);
        }

        .footer {
            background-color: #8c0000;
        }
    </style>

    @yield('styles')
</head>
<body>

    <!-- NAVBAR ADMIN -->
    <nav class="navbar text-white px-8 py-5 shadow-md flex justify-between items-center sticky top-0 z-50">
        <div class="font-bold text-2xl flex items-center gap-2">
            <i class="bi bi-tools"></i> Panel Admin | Concretera Huancayo
        </div>
        <div class="flex gap-4 text-sm">
            <a href="{{ route('admin.inicio') }}" class="admin-link">Inicio</a>
            <a href="{{ route('clientes.index') }}" class="admin-link">Clientes</a>
            <a href="{{ route('admin.productos.index') }}" class="admin-link">Productos</a>
            <a href="{{ route('admin.pagos.index') }}" class="admin-link">Pagos</a>
            <a href="{{ route('admin.empleados.index') }}" class="admin-link">Empleados</a>
            <a href="{{ route('admin.vehiculos.index') }}" class="admin-link">Vehículos</a>
            <a href="{{ route('admin.estadisticas.index') }}" class="admin-link">Estadísticas</a>
        </div>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="max-w-7xl mx-auto px-8 py-10">
        @yield('content')
    </main>

    <!-- FOOTER ADMIN -->
    <footer class="footer text-white text-center py-4 text-sm">
        © {{ date('Y') }} Concretera Huancayo - Panel Administrativo
    </footer>

{{-- Scripts dinámicos que se apilan desde las vistas --}}
@stack('scripts')

</body>
</html>
