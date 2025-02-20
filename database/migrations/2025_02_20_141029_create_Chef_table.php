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
        Schema::create('Chef', function (Blueprint $table) {
            $table->integer('idChef', true);
            $table->string('name', 45);
            $table->string('pic_idcard', 100);
            $table->string('pic_certificate', 100);
            $table->enum('status', ['complete', 'decline', 'pending']);
            $table->string('description_status', 45)->nullable();
            $table->integer('idAccount')->index('fk_Chef_Account1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Chef');
    }
};
