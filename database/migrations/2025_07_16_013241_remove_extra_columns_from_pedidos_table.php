<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn(['fecha', 'metros_cubicos', 'monto']); // ❌ eliminar campos erróneos
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->date('fecha')->nullable();
            $table->decimal('metros_cubicos', 8, 2)->nullable();
            $table->decimal('monto', 10, 2)->nullable();
        });
    }
};
