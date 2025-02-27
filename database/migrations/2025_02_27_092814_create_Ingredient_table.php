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
        Schema::create('Ingredient', function (Blueprint $table) {
            $table->integer('idIngredeint', true);
            $table->string('name', 45);
            $table->enum('type', ['Meat', 'Fruit/Vegetable', 'Seasoning', 'Seafood', 'Dairy', 'Egg', 'Grain/Flour', 'Oils/Fats', 'Processed Foods']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Ingredient');
    }
};
