<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbVendaTable extends Migration
{
    public function up()
    {
        Schema::create('tbVenda', function (Blueprint $table) {
            $table->id('id_venda');
            $table->date('data_venda');
            $table->float('valor_venda');
            $table->unsignedBigInteger('tbUsuario_id_usuario');
            $table->timestamps();

            $table->foreign('tbUsuario_id_usuario')->references('id_usuario')->on('tbUsuario')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbVenda');
    }
}
