<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPacoteRemoveIngressoAddDia extends Migration
{
    public function up()
    {
        Schema::table('tbPacote', function (Blueprint $table) {
            $table->dropForeign(['tbIngresso_id_ingresso']);
            $table->dropColumn('tbIngresso_id_ingresso');
            $table->tinyInteger('dia_semana')->nullable();
        });
    }

    public function down()
    {
        Schema::table('tbPacote', function (Blueprint $table) {
            $table->unsignedBigInteger('tbIngresso_id_ingresso')->nullable();
            $table->foreign('tbIngresso_id_ingresso')->references('id_ingresso')->on('tbIngresso');
            $table->dropColumn('dia_semana');
        });
    }
}
