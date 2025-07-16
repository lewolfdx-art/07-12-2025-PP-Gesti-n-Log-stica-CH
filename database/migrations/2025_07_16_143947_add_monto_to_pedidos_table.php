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
            $table->decimal('monto', 10, 2)->nullable(); // o ajusta según tu lógica
        });
    }
    
    public function down()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn('monto');
        });
    }
    
};
