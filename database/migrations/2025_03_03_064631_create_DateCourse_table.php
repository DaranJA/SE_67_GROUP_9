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
        Schema::create('DateCourse', function (Blueprint $table) {
            $table->integer('idDateCourse', true);
            $table->integer(' Book_Studio_id Book_Studio')->index('fk_DateCourse_ Book_Studio1_idx');
            $table->enum('time', ['08.00-12.00', '13.00-17.00', '08.00-17.00']);
            $table->date('date');
            $table->integer('idCourse')->index('fk_DateCourse_Course1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('DateCourse');
    }
};
