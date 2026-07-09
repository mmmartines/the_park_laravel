<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbBrinquedoTable extends Migration
{
    public function up()
    {
        Schema::create('tbBrinquedo', function (Blueprint $table) {
            $table->id('id_brinquedo');
            $table->string('nome_brinquedo', 45);
            $table->string('imagem_brinquedo', 255)->nullable();
            $table->integer('sessao_brinquedo');
            $table->integer('capacidade_brinquedo');
            $table->boolean('ativa_brinquedo')->nullable()->default(true);
            $table->unsignedBigInteger('tbIngresso_id_ingresso');
            $table->timestamps();

            $table->foreign('tbIngresso_id_ingresso')->references('id_ingresso')->on('tbIngresso')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbBrinquedo');
    }
}
