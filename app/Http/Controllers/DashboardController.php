<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Vehiculo;
use App\Models\Pago;
use App\Models\Deuda;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Clientes
        $clientesTotales = Cliente::count();
        $clientesActivos = Cliente::where('estado', 'activo')->count();
        $clientesConPagos = Pedido::where('estado', 'pagado')->distinct('cliente_id')->count('cliente_id');
        $clientesSinPagos = $clientesTotales - $clientesConPagos;

        // Producción y pedidos
        $produccionTotal = Pedido::sum('volumen_m3');
        $pedidosPendientes = Pedido::where('estado', 'pendiente')->count();

        // Finanzas
        $ingresosMes = Pedido::whereMonth('fecha_entrega', Carbon::now()->month)->sum('monto');
        $pagosRecibidos = Pago::where('estado', 'completado')->sum('abono'); // Abonos recibidos
        $facturacionEntregada = Pago::where('estado', 'completado')->sum('monto_total'); // Total facturado
        $deudaAcumulada = Deuda::whereIn('estado', ['pendiente', 'abonado'])->sum('monto');

        // Recursos
        $empleadosActivos = Empleado::where('estado', 'activo')->count();
        $vehiculosDisponibles = Vehiculo::where('estado', 'disponible')->count();

        // Gráfica de ventas mensuales
        $ventasMensuales = Pedido::selectRaw('MONTH(created_at) as mes, SUM(monto) as total')
            ->groupBy('mes')
            ->pluck('total', 'mes')
            ->toArray();

        $ventasMensualesFull = array_fill(1, 12, 0);
        foreach ($ventasMensuales as $mes => $total) {
            $ventasMensualesFull[$mes] = $total;
        }

        return view('admin.estadisticas', [
            'clientesTotales' => $clientesTotales,
            'clientesActivos' => $clientesActivos,
            'clientesConPagos' => $clientesConPagos,
            'clientesSinPagos' => $clientesSinPagos,
            'produccionTotal' => $produccionTotal,
            'pedidosPendientes' => $pedidosPendientes,
            'ingresosMes' => $ingresosMes,
            'pagosRecibidos' => $pagosRecibidos,
            'facturacionPedidos' => $facturacionEntregada, // 💡 Corregido
            'deudaAcumulada' => $deudaAcumulada,           // 💡 Corregido
            'empleadosActivos' => $empleadosActivos,
            'vehiculosDisponibles' => $vehiculosDisponibles,
            'ventasMensuales' => array_values($ventasMensualesFull)
        ]);
    }
}
