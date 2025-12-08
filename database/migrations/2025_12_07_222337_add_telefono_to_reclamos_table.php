<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reclamos', function (Blueprint $table) {
            $table->string('telefono', 9)->after('email'); // 9 dígitos exactos
            $table->string('ip', 45)->nullable()->after('mensaje'); // opcional, para rastreo
        });
    }

    public function down()
    {
        Schema::table('reclamos', function (Blueprint $table) {
            $table->dropColumn(['telefono', 'ip']);
        });
    }
};