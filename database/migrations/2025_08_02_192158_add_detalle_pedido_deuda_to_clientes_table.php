<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            // 📦 Datos del pedido
            $table->decimal('metros_cubicos', 8, 2)->nullable()->after('lng');
            $table->decimal('precio_m3', 8, 2)->nullable()->after('metros_cubicos');
            $table->decimal('monto_deuda', 10, 2)->nullable()->after('precio_m3');
            $table->string('tipo_concreto')->nullable()->after('monto_deuda');

            // 💵 Estado de deuda
            $table->enum('estado_deuda', ['pendiente', 'abonado', 'pagado'])->default('pendiente')->after('tipo_concreto');
            $table->text('observaciones_deuda')->nullable()->after('estado_deuda');
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            // ❌ Revertir cambios
            $table->dropColumn(['metros_cubicos', 'precio_m3', 'monto_deuda', 'tipo_concreto', 'estado_deuda', 'observaciones_deuda']);
        });
    }
};
