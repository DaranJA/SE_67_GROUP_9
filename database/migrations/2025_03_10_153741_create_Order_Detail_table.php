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
        Schema::create('Order_Detail', function (Blueprint $table) {
            $table->integer('idOrder_Detail', true);
            $table->integer('idShop_Ingredient')->index('fk_Order_Detail_Shop_Ingredient1_idx');
            $table->float('count', 10, 0);
            $table->float('amount', 10, 0);
            $table->integer('idOrder_Ingredient')->index('fk_Order_Detail_Order_Ingredient1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Order_Detail');
    }
};
