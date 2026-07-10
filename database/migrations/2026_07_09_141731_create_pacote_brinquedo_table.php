<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePacoteBrinquedoTable extends Migration
{
    public function up()
    {
        Schema::create('tbPacoteBrinquedo', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tbPacote_id_pacote');
            $table->unsignedBigInteger('tbBrinquedo_id_brinquedo');
            $table->timestamps();

            $table->foreign('tbPacote_id_pacote')->references('id_pacote')->on('tbPacote')->onDelete('cascade');
            $table->foreign('tbBrinquedo_id_brinquedo')->references('id_brinquedo')->on('tbBrinquedo')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbPacoteBrinquedo');
    }
}
