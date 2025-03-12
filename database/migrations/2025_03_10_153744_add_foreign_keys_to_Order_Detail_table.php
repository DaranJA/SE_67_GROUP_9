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
        Schema::table('Order_Detail', function (Blueprint $table) {
            $table->foreign(['idOrder_Ingredient'], 'fk_Order_Detail_Order_Ingredient1')->references(['idOrder_Ingredient'])->on('Order_Ingredient')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idShop_Ingredient'], 'fk_Order_Detail_Shop_Ingredient1')->references(['idShop_Ingredient'])->on('Shop_Ingredient')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Order_Detail', function (Blueprint $table) {
            $table->dropForeign('fk_Order_Detail_Order_Ingredient1');
            $table->dropForeign('fk_Order_Detail_Shop_Ingredient1');
        });
    }
};
