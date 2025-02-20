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
        Schema::create('Requirement_Equipment', function (Blueprint $table) {
            $table->integer('idRequirement_Equipment', true);
            $table->integer('id Book_Studio')->index('fk_Requirement_Equipment_ Book_Studio1_idx');
            $table->enum('status', ['complete', 'decline', 'pending']);
            $table->string('description', 45)->nullable();
            $table->integer('idEquipment')->index('fk_Requirement_Equipment_Equipment1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Requirement_Equipment');
    }
};
