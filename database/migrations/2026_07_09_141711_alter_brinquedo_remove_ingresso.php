<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterBrinquedoRemoveIngresso extends Migration
{
    public function up()
    {
        Schema::table('tbBrinquedo', function (Blueprint $table) {
            $table->dropForeign(['tbIngresso_id_ingresso']);
            $table->dropColumn('tbIngresso_id_ingresso');
        });
    }

    public function down()
    {
        Schema::table('tbBrinquedo', function (Blueprint $table) {
            $table->unsignedBigInteger('tbIngresso_id_ingresso')->nullable();
            $table->foreign('tbIngresso_id_ingresso')->references('id_ingresso')->on('tbIngresso');
        });
    }
}
