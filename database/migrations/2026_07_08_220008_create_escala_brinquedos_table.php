<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEscalaBrinquedosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbEscalaBrinquedo', function (Blueprint $table) {
            $table->id('id_escala');
            $table->foreignId('tbBrinquedo_id_brinquedo')->constrained('tbBrinquedo', 'id_brinquedo')->onDelete('cascade');
            $table->tinyInteger('dia_semana'); // 0=Domingo, 6=Sábado
            $table->time('horario_inicio');
            $table->time('horario_fim');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('escala_brinquedos');
    }
}
