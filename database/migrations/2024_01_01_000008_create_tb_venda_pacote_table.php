<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbVendaPacoteTable extends Migration
{
    public function up()
    {
        Schema::create('tbVendaPacote', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tbVenda_id_venda');
            $table->unsignedBigInteger('tbPacote_id_pacote');
            $table->integer('quantidade_pac');
            $table->timestamps();

            $table->foreign('tbVenda_id_venda')->references('id_venda')->on('tbVenda')->onDelete('cascade');
            $table->foreign('tbPacote_id_pacote')->references('id_pacote')->on('tbPacote')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbVendaPacote');
    }
}
