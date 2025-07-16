<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->renameColumn('deuda', 'saldo_deuda');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->renameColumn('saldo_deuda', 'deuda');
        });
    }
    
};
