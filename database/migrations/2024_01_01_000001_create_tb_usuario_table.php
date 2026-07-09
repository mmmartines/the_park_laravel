<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbUsuarioTable extends Migration
{
    public function up()
    {
        Schema::create('tbUsuario', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nome', 45);
            $table->date('data_nasc');
            $table->string('rg', 20)->unique();
            $table->string('cpf', 20)->unique();
            $table->string('telefone', 20)->nullable();
            $table->string('email', 45)->unique();
            $table->string('senha', 255); // increased to 255 for bcrypt hash
            $table->boolean('ativa')->nullable()->default(true);
            $table->boolean('is_adm')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbUsuario');
    }
}
