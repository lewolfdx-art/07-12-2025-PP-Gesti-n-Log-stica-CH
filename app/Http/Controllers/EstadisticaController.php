<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Pago;
use App\Models\Pedido;
use App\Models\Empleado;
use App\Models\Vehiculo;

class EstadisticaController extends Controller
{
    public function index()
    {
        // Totales existentes
        $clientesTotales = Cliente::count();
        $clientesActivos = Cliente::where('estado', 'activo')->count();

        $ingresosMes = Pago::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('abono');

        $pedidosPendientes = Pedido::where('estado', 'pendiente')->count();
        $produccionTotal = Pedido::sum('volumen_m3'); // o 'metros_cubicos' si lo usas así

        // Cambiar aquí:
        $deudaAcumulada = Cliente::sum('monto_deuda');

        $empleadosActivos = Empleado::where('estado', 'activo')->count();
        $vehiculosDisponibles = Vehiculo::where('estado', 'disponible')->count();

        // Nuevos indicadores financieros
        $pagosRecibidos = Pago::sum('abono');
        $facturacionPedidos = Pedido::where('estado', 'entregado')->sum('monto');

        $clientesConPagos = Pago::distinct('cliente_id')->count('cliente_id');
        $clientesSinPagos = Cliente::count() - $clientesConPagos;

        // Ventas reales por cada mes del año actual
        $ventasMensuales = [];
        for ($mes = 1; $mes <= 12; $mes++) {
            $ventasMensuales[] = Pago::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $mes)
                ->sum('abono');
        }

        return view('estadisticas.index', compact(
            'clientesTotales',
            'clientesActivos',
            'ingresosMes',
            'pedidosPendientes',
            'produccionTotal',
            'deudaAcumulada',
            'empleadosActivos',
            'vehiculosDisponibles',
            'ventasMensuales',
            'pagosRecibidos',
            'facturacionPedidos',
            'clientesConPagos',
            'clientesSinPagos'
        ));
    }
}
