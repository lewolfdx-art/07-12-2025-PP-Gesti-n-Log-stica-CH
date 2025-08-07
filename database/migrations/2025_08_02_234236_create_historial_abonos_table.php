<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_abonos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pago_id')->constrained('pagos')->onDelete('cascade'); // 🔗 Relación con pagos
            $table->decimal('monto', 10, 2);  // 💰 Monto abonado
            $table->date('fecha');            // 📅 Fecha del abono
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_abonos');
    }
};
