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
        Schema::table('pedidos', function (Blueprint $table) {
            $table->decimal('volumen_m3', 8, 2)->default(0)->after('monto');
        });
    }
    
    public function down()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn('volumen_m3');
        });
    }
    
};
