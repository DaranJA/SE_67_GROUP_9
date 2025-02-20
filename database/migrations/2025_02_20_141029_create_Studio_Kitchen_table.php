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
        Schema::create('Studio_Kitchen', function (Blueprint $table) {
            $table->integer('idStudio_Kitchen', true);
            $table->integer('capacity');
            $table->string('location');
            $table->float('halfdayprice', 10, 0);
            $table->float('fulldayprice', 10, 0);
            $table->string('roomname', 45);
            $table->integer('idtable1')->index('fk_Studio_Kitchen_Studio1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Studio_Kitchen');
    }
};
