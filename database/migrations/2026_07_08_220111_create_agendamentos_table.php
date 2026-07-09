<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgendamentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbAgendamento', function (Blueprint $table) {
            $table->id('id_agendamento');
            $table->foreignId('tbVenda_id_venda')->constrained('tbVenda', 'id_venda')->onDelete('cascade');
            $table->foreignId('tbBrinquedo_id_brinquedo')->constrained('tbBrinquedo', 'id_brinquedo')->onDelete('cascade');
            $table->date('data_agendada');
            $table->time('horario_agendado');
            $table->integer('quantidade');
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
        Schema::dropIfExists('agendamentos');
    }
}
