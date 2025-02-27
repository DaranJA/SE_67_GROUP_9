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
        Schema::table('DateCourse', function (Blueprint $table) {
            $table->foreign([' Book_Studio_id Book_Studio'], 'fk_DateCourse_ Book_Studio1')->references(['id Book_Studio'])->on(' Book_Studio')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idCourse'], 'fk_DateCourse_Course1')->references(['idCourse'])->on('Course')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('DateCourse', function (Blueprint $table) {
            $table->dropForeign('fk_DateCourse_ Book_Studio1');
            $table->dropForeign('fk_DateCourse_Course1');
        });
    }
};
