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
        Schema::create('Shop_Ingredient', function (Blueprint $table) {
            $table->integer('idShop_Ingredient', true);
            $table->integer('idIngredeint')->index('fk_Shop_Ingredient_Ingredeint1_idx');
            $table->integer('idShop')->index('fk_Shop_Ingredient_Shop1_idx');
            $table->string('picture', 100);
            $table->float('weightperunit', 10, 0);
            $table->enum('unitname', ['kilogram', 'gram', '', '']);
            $table->float('priceperunit', 10, 0);
            $table->float('count', 10, 0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Shop_Ingredient');
    }
};
