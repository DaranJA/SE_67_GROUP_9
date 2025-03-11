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
        Schema::table('Studio_Kitchen_Equipment', function (Blueprint $table) {
            $table->foreign(['idEquipment'], 'fk_Studio_Kitchen_Equipment_Equipment1')->references(['idEquipment'])->on('Equipment')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idStudio_Kitchen'], 'fk_Studio_Kitchen_Equipment_Studio_Kitchen1')->references(['idStudio_Kitchen'])->on('Studio_Kitchen')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Studio_Kitchen_Equipment', function (Blueprint $table) {
            $table->dropForeign('fk_Studio_Kitchen_Equipment_Equipment1');
            $table->dropForeign('fk_Studio_Kitchen_Equipment_Studio_Kitchen1');
        });
    }
};
