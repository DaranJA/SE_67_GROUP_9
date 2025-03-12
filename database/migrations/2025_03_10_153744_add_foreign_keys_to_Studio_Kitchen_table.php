<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Studio_Kitchen', function (Blueprint $table) {
            $table->foreign(['idtable1'], 'fk_Studio_Kitchen_Studio1')->references(['idtable1'])->on('Studio')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Studio_Kitchen', function (Blueprint $table) {
            $table->dropForeign('fk_Studio_Kitchen_Studio1');
        });
    }
};
