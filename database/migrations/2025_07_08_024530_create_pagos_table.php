<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();

            // 🔗 Relación con clientes
            $table->foreignId('cliente_id')->constrained()->onDelete('cascade');

            // 💰 Campos principales
            $table->decimal('monto_total', 10, 2);   // Monto total de la compra/pedido
            $table->decimal('abono', 10, 2);         // Pago realizado por el cliente
            $table->decimal('saldo_deuda', 10, 2);   // Lo que queda pendiente después del abono

            // 📆 Información del pago
            $table->date('fecha');
            $table->string('metodo');                // Efectivo, transferencia, Yape, etc.
            $table->string('estado')->default('pendiente'); // pendiente, completado, etc.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
