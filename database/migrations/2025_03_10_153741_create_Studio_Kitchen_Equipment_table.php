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
        Schema::create('Studio_Kitchen_Equipment', function (Blueprint $table) {
            $table->integer('idStudio_Kitchen_Equipment', true);
            $table->integer('idEquipment')->index('fk_Studio_Kitchen_Equipment_Equipment1_idx');
            $table->integer('idStudio_Kitchen')->index('fk_Studio_Kitchen_Equipment_Studio_Kitchen1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Studio_Kitchen_Equipment');
    }
};
