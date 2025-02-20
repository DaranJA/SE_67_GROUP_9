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
        Schema::table('Course_Student', function (Blueprint $table) {
            $table->foreign(['idAccount'], 'fk_Course_Student_Account1')->references(['idAccount'])->on('Account')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idCourse'], 'fk_Course_Student_Course1')->references(['idCourse'])->on('Course')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Course_Student', function (Blueprint $table) {
            $table->dropForeign('fk_Course_Student_Account1');
            $table->dropForeign('fk_Course_Student_Course1');
        });
    }
};
