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
        Schema::create('Order_Ingredient', function (Blueprint $table) {
            $table->integer('idOrder_Ingredient', true);
            $table->integer('idAccount')->nullable()->index('fk_Order_Ingredient_Account1_idx');
            $table->integer('idLocation')->nullable()->index('fk_Order_Ingredient_Location1_idx');
            $table->integer('idCourse')->nullable()->index('fk_Order_Ingredient_Course1_idx');
            $table->integer('id Book_Studio')->nullable()->index('fk_Order_Ingredient_ Book_Studio1_idx');
            $table->dateTime('Date_Studio')->nullable();
            $table->enum('status', ['complete', 'decline', 'pending']);
            $table->string('description_status', 45)->nullable();
            $table->string('Order_Ingredientcol', 45)->nullable();
            $table->float('total', 10, 0);

            $table->index(['idCourse'], 'fk_Order_Ingredient_Course2_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Order_Ingredient');
    }
};
