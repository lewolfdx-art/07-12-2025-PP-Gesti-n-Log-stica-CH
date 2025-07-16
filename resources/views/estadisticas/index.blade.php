@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white rounded-lg shadow">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-blue-900">Estadísticas Generales</h1>
        <a href="{{ route('dashboard') }}" class="inline-block bg-gray-700 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded">
            <i class="bi bi-arrow-left-circle me-1"></i> Volver al Panel
        </a>
    </div>

    {{-- Tarjetas estadísticas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        {{-- Clientes --}}
        <div class="p-4 bg-blue-700 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Clientes Totales</h2>
            <p class="text-3xl font-bold">{{ $clientesTotales }}</p>
        </div>

        <div class="p-4 bg-green-600 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Clientes Activos</h2>
            <p class="text-3xl font-bold">{{ $clientesActivos }}</p>
        </div>

        <div class="p-4 bg-yellow-600 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Clientes con Pagos</h2>
            <p class="text-3xl font-bold">{{ $clientesConPagos }}</p>
        </div>

        <div class="p-4 bg-gray-700 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Clientes sin Pagos</h2>
            <p class="text-3xl font-bold">{{ $clientesSinPagos }}</p>
        </div>

        {{-- Producción y pedidos --}}
        <div class="p-4 bg-indigo-600 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Producción Total (m³)</h2>
            <p class="text-3xl font-bold">{{ $produccionTotal }}</p>
        </div>

        <div class="p-4 bg-red-600 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Pedidos Pendientes</h2>
            <p class="text-3xl font-bold">{{ $pedidosPendientes }}</p>
        </div>

        {{-- Finanzas --}}
        <div class="p-4 bg-yellow-500 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Ingresos del Mes</h2>
            <p class="text-3xl font-bold">S/ {{ number_format($ingresosMes, 2) }}</p>
        </div>

        <div class="p-4 bg-green-700 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Pagos Recibidos (S/.)</h2>
            <p class="text-3xl font-bold">S/ {{ number_format($pagosRecibidos, 2) }}</p>
        </div>

        <div class="p-4 bg-yellow-600 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Facturación Entregada (S/.)</h2>
            <p class="text-3xl font-bold">S/ {{ number_format($facturacionPedidos, 2) }}</p>
        </div>

        <div class="p-4 bg-indigo-800 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Deuda Acumulada</h2>
            <p class="text-3xl font-bold">S/ {{ number_format($deudaAcumulada, 2) }}</p>
        </div>

        {{-- Empleados y Vehículos --}}
        <div class="p-4 bg-green-600 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Empleados Activos</h2>
            <p class="text-3xl font-bold">{{ $empleadosActivos }}</p>
        </div>

        <div class="p-4 bg-purple-600 text-white rounded shadow-lg">
            <h2 class="text-lg font-semibold">Vehículos Disponibles</h2>
            <p class="text-3xl font-bold">{{ $vehiculosDisponibles }}</p>
        </div>

    </div>

    {{-- Gráfico de ventas mensuales --}}
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4 text-center text-blue-800">Ventas Mensuales</h2>
        <canvas id="graficoVentas" class="w-full h-64"></canvas>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('graficoVentas').getContext('2d');
    const ventasMensuales = @json($ventasMensuales);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Setiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ],
            datasets: [{
                label: 'Ventas (S/.)',
                data: ventasMensuales,
                backgroundColor: '#1E40AF',
                borderColor: '#1E3A8A',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'S/ ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'S/ ' + value;
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
    