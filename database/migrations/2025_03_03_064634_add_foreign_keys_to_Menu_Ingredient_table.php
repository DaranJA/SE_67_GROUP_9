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
        Schema::table('Menu_Ingredient', function (Blueprint $table) {
            $table->foreign(['idIngredeint'], 'fk_Menu_Ingredient_Ingredeint1')->references(['idIngredeint'])->on('Ingredient')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idMenu'], 'fk_Menu_Ingredient_Menu1')->references(['idMenu'])->on('Menu')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Menu_Ingredient', function (Blueprint $table) {
            $table->dropForeign('fk_Menu_Ingredient_Ingredeint1');
            $table->dropForeign('fk_Menu_Ingredient_Menu1');
        });
    }
};
