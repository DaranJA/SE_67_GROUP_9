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
        Schema::create('Course_Student', function (Blueprint $table) {
            $table->integer('idCourse_Student', true);
            $table->integer('idAccount')->index('fk_Course_Student_Account1_idx');
            $table->integer('idCourse')->index('fk_Course_Student_Course1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Course_Student');
    }
};
