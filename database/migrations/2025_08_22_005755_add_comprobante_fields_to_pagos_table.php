<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->string('serie')->default('B001');
            $table->integer('correlativo')->default(1);
            $table->string('numero_comprobante')->nullable(); // Ej. "B001-000001"
            $table->enum('tipo_comprobante', ['boleta', 'factura'])->default('boleta');
        });
    }

    public function down(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropColumn(['serie', 'correlativo', 'numero_comprobante', 'tipo_comprobante']);
        });
    }
};
