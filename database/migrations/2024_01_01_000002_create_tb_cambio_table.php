<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbCambioTable extends Migration
{
    public function up()
    {
        Schema::create('tbCambio', function (Blueprint $table) {
            $table->date('data_cambio')->primary();
            $table->float('valor_dolar');
            $table->float('valor_peso');
            $table->float('valor_euro');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbCambio');
    }
}
