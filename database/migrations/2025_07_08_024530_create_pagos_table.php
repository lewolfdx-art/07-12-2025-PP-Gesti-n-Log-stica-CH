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

            // Relación con clientes
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');

            $table->string('concepto')->nullable(); // Opcional

            // Nuevos campos
            $table->decimal('monto_total', 10, 2); // Precio total del producto o pedido
            $table->decimal('abono', 10, 2);       // Lo que pagó el cliente
            $table->decimal('deuda', 10, 2);       // Calculado automáticamente

            $table->date('fecha');
            $table->string('metodo', 100);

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
