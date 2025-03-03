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
        Schema::create('Role_Account', function (Blueprint $table) {
            $table->integer('idRole_Account', true);
            $table->integer('idRole')->index('fk_Role_Account_Role_idx');
            $table->integer('idAccount')->index('fk_Role_Account_Account1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Role_Account');
    }
};
