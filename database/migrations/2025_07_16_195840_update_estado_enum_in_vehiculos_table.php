<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 🚨 Cambia el ENUM directamente con SQL crudo
        DB::statement("ALTER TABLE vehiculos MODIFY estado ENUM('disponible', 'proceso de vaciado en curso', 'en mantenimiento') NULL");
    }

    public function down(): void
    {
        // 🧯 Opción de revertir si necesitas
        DB::statement("ALTER TABLE vehiculos MODIFY estado ENUM('disponible', 'en mantenimiento') NULL");
    }
};
