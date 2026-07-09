<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbVendaIngressoTable extends Migration
{
    public function up()
    {
        Schema::create('tbVendaIngresso', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tbVenda_id_venda');
            $table->unsignedBigInteger('tbIngresso_id_ingresso');
            $table->integer('quantidade_ing');
            $table->timestamps();

            $table->foreign('tbVenda_id_venda')->references('id_venda')->on('tbVenda')->onDelete('cascade');
            $table->foreign('tbIngresso_id_ingresso')->references('id_ingresso')->on('tbIngresso')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbVendaIngresso');
    }
}
