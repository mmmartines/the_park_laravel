<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tbUsuario', function (Blueprint $table) {
            $table->string('tipo', 20)->default('cliente');
        });

        // Migrate data
        DB::table('tbUsuario')->where('is_adm', true)->update(['tipo' => 'adm']);
        DB::table('tbUsuario')->where('is_adm', false)->update(['tipo' => 'cliente']);

        Schema::table('tbUsuario', function (Blueprint $table) {
            $table->dropColumn('is_adm');
        });
    }

    public function down()
    {
        Schema::table('tbUsuario', function (Blueprint $table) {
            $table->boolean('is_adm')->default(false);
        });

        // Revert data
        DB::table('tbUsuario')->where('tipo', 'adm')->update(['is_adm' => true]);
        DB::table('tbUsuario')->where('tipo', '!=', 'adm')->update(['is_adm' => false]);

        Schema::table('tbUsuario', function (Blueprint $table) {
            $table->dropColumn('tipo');
        });
    }
};
