<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reclamos', function (Blueprint $table) {
            $table->string('dni', 8)->after('nombre');
            $table->string('domicilio')->after('dni');
            $table->enum('tipo_bien', ['producto', 'servicio'])->default('servicio')->after('email');
            $table->enum('tipo_reclamo', ['reclamo', 'queja'])->default('reclamo')->after('tipo_bien');
            $table->text('firma')->nullable()->after('mensaje');
        });
    }

    public function down()
    {
        Schema::table('reclamos', function (Blueprint $table) {
            $table->dropColumn(['dni', 'domicilio', 'tipo_bien', 'tipo_reclamo', 'firma']);
        });
    }
};