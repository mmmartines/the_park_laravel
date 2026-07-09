<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbIngressoTable extends Migration
{
    public function up()
    {
        Schema::create('tbIngresso', function (Blueprint $table) {
            $table->id('id_ingresso');
            $table->string('tipo_ingresso', 45);
            $table->float('valor_ingresso');
            $table->boolean('ativa_ingresso')->nullable()->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbIngresso');
    }
}
