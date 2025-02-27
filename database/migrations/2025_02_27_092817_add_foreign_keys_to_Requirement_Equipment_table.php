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
        Schema::table('Requirement_Equipment', function (Blueprint $table) {
            $table->foreign(['id Book_Studio'], 'fk_Requirement_Equipment_ Book_Studio1')->references(['id Book_Studio'])->on(' Book_Studio')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idEquipment'], 'fk_Requirement_Equipment_Equipment1')->references(['idEquipment'])->on('Equipment')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Requirement_Equipment', function (Blueprint $table) {
            $table->dropForeign('fk_Requirement_Equipment_ Book_Studio1');
            $table->dropForeign('fk_Requirement_Equipment_Equipment1');
        });
    }
};
