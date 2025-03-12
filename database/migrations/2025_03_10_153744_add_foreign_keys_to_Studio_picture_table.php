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
        Schema::table('Studio_picture', function (Blueprint $table) {
            $table->foreign(['idStudio_Kitchen'], 'Studio_picture_ibfk_1')->references(['idStudio_Kitchen'])->on('Studio_Kitchen')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Studio_picture', function (Blueprint $table) {
            $table->dropForeign('Studio_picture_ibfk_1');
        });
    }
};
