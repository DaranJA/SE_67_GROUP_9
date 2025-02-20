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
        Schema::create('Menu_Ingredient', function (Blueprint $table) {
            $table->integer('idMenu_Ingredient', true);
            $table->integer('idIngredeint')->index('fk_Menu_Ingredient_Ingredeint1_idx');
            $table->integer('idMenu')->index('fk_Menu_Ingredient_Menu1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Menu_Ingredient');
    }
};
