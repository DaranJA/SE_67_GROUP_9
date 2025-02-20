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
        Schema::create('Course_Menu', function (Blueprint $table) {
            $table->integer('idCourse_Menu', true);
            $table->integer('idCourse')->index('fk_Course_Menu_Course1_idx');
            $table->integer('idMenu')->index('fk_Course_Menu_Menu1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Course_Menu');
    }
};
