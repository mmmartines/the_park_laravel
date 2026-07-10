<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRequerDocumentoToTbingressoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbIngresso', function (Blueprint $table) {
            $table->boolean('requer_documento')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbIngresso', function (Blueprint $table) {
            $table->dropColumn('requer_documento');
        });
    }
}
