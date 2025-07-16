<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');

            $table->date('fecha');
            $table->decimal('metros_cubicos', 8, 2); // volumen solicitado
            $table->string('tipo_concreto')->nullable(); // opcional
            $table->string('direccion_entrega')->nullable(); // opcional
            $table->decimal('monto', 10, 2)->nullable(); // total en soles
            $table->string('estado')->default('pendiente'); // pendiente, entregado, cancelado

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
