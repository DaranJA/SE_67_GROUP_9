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
        Schema::table('Order_Ingredient', function (Blueprint $table) {
            $table->foreign(['id Book_Studio'], 'fk_Order_Ingredient_ Book_Studio1')->references(['id Book_Studio'])->on(' Book_Studio')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idAccount'], 'fk_Order_Ingredient_Account1')->references(['idAccount'])->on('Account')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idCourse'], 'fk_Order_Ingredient_Course1')->references(['idCourse'])->on('Course')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idCourse'], 'fk_Order_Ingredient_Course2')->references(['idCourse'])->on('Course')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idLocation'], 'fk_Order_Ingredient_Location1')->references(['idLocation'])->on('Location')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Order_Ingredient', function (Blueprint $table) {
            $table->dropForeign('fk_Order_Ingredient_ Book_Studio1');
            $table->dropForeign('fk_Order_Ingredient_Account1');
            $table->dropForeign('fk_Order_Ingredient_Course1');
            $table->dropForeign('fk_Order_Ingredient_Course2');
            $table->dropForeign('fk_Order_Ingredient_Location1');
        });
    }
};
