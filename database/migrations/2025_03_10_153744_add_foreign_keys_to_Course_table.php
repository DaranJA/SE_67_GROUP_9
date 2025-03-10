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
        Schema::table('Course', function (Blueprint $table) {
            $table->foreign(['idChef'], 'fk_Course_Chef1')->references(['idChef'])->on('Chef')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Course', function (Blueprint $table) {
            $table->dropForeign('fk_Course_Chef1');
        });
    }
};
