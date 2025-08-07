<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pedido;

class VerIndicadoresDashboard extends Command
{
    protected $signature = 'dashboard:ver';
    protected $description = 'Muestra Facturación Entregada y Deuda Acumulada en la terminal';

    public function handle()
    {
        // Cambia 'monto' si tu tabla pedidos usa otro campo
        $facturacion = Pedido::where('estado', 'entregado')->sum('monto');
        $deuda = Pedido::where('estado', 'pendiente')->sum('monto');

        $this->info("📊 Facturación Entregada: S/ " . number_format($facturacion, 2));
        $this->info("📊 Deuda Acumulada: S/ " . number_format($deuda, 2));
    }
}
