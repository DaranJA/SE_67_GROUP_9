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
        Schema::create('Studio_picture', function (Blueprint $table) {
            $table->integer('idStudio_picture', true);
            $table->integer('idStudio_Kitchen')->index('Studio_Kitchen_idStudio_Kitchen');
            $table->string('picture', 100);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Studio_picture');
    }
};
