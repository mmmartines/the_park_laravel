<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsuarioSaldoPacotesTable extends Migration
{
    public function up()
    {
        Schema::create('tbUsuarioSaldoPacote', function (Blueprint $table) {
            $table->id('id_saldo');
            $table->unsignedBigInteger('tbUsuario_id_usuario');
            $table->unsignedBigInteger('tbPacote_id_pacote');
            $table->integer('quantidade_restante');
            $table->timestamps();

            $table->foreign('tbUsuario_id_usuario')->references('id_usuario')->on('tbUsuario')->onDelete('cascade');
            $table->foreign('tbPacote_id_pacote')->references('id_pacote')->on('tbPacote')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbUsuarioSaldoPacote');
    }
}
