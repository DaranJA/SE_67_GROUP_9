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
        Schema::table(' Book_Studio', function (Blueprint $table) {
            $table->foreign(['idChef'], 'fk_ Book_Studio_Chef1')->references(['idChef'])->on('Chef')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idStudio_Kitchen'], 'fk_ Book_Studio_Studio_Kitchen1')->references(['idStudio_Kitchen'])->on('Studio_Kitchen')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table(' Book_Studio', function (Blueprint $table) {
            $table->dropForeign('fk_ Book_Studio_Chef1');
            $table->dropForeign('fk_ Book_Studio_Studio_Kitchen1');
        });
    }
};
