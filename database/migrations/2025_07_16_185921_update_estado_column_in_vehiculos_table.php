<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE vehiculos MODIFY estado ENUM('disponible', 'proceso de vaciado en curso', 'en mantenimiento') NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE vehiculos MODIFY estado ENUM('disponible', 'en mantenimiento') NULL");
    }
};
