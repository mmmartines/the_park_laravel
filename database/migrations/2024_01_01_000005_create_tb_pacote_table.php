<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbPacoteTable extends Migration
{
    public function up()
    {
        Schema::create('tbPacote', function (Blueprint $table) {
            $table->id('id_pacote');
            $table->string('nome_pacote', 45);
            $table->integer('quantidade_ingresso');
            $table->float('valor_pacote');
            $table->boolean('ativa_pacote')->nullable()->default(true);
            $table->unsignedBigInteger('tbIngresso_id_ingresso');
            $table->timestamps();

            $table->foreign('tbIngresso_id_ingresso')->references('id_ingresso')->on('tbIngresso')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbPacote');
    }
}
