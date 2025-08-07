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
        Schema::table('pagos', function (Blueprint $table) {
            if (!Schema::hasColumn('pagos', 'monto_total')) {
                $table->decimal('monto_total', 10, 2)->nullable()->after('cliente_id');
            }
            if (!Schema::hasColumn('pagos', 'monto_deuda_referencia')) {
                $table->decimal('monto_deuda_referencia', 10, 2)->nullable()->after('monto_total');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropColumn(['monto_total', 'monto_deuda_referencia']);
        });
    }
};
