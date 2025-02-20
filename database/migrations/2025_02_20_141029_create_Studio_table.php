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
        Schema::create('Studio', function (Blueprint $table) {
            $table->integer('idtable1', true);
            $table->string('name', 45);
            $table->string('pic_idcard', 100);
            $table->string('pic_dbd', 100);
            $table->enum('status', ['complete', 'decline', 'pending']);
            $table->string('description_status', 45)->nullable();
            $table->integer('idAccount')->index('fk_Studio_Account1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Studio');
    }
};
