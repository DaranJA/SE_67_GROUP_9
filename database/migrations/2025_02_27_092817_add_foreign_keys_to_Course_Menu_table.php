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
        Schema::table('Course_Menu', function (Blueprint $table) {
            $table->foreign(['idCourse'], 'fk_Course_Menu_Course1')->references(['idCourse'])->on('Course')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idMenu'], 'fk_Course_Menu_Menu1')->references(['idMenu'])->on('Menu')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Course_Menu', function (Blueprint $table) {
            $table->dropForeign('fk_Course_Menu_Course1');
            $table->dropForeign('fk_Course_Menu_Menu1');
        });
    }
};
