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
        Schema::table('Shop_Ingredient', function (Blueprint $table) {
            $table->foreign(['idIngredeint'], 'fk_Shop_Ingredient_Ingredeint1')->references(['idIngredeint'])->on('Ingredient')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idShop'], 'fk_Shop_Ingredient_Shop1')->references(['idShop'])->on('Shop')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Shop_Ingredient', function (Blueprint $table) {
            $table->dropForeign('fk_Shop_Ingredient_Ingredeint1');
            $table->dropForeign('fk_Shop_Ingredient_Shop1');
        });
    }
};
