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
        Schema::table('Location', function (Blueprint $table) {
            $table->foreign(['idAccount'], 'fk_Location_Account1')->references(['idAccount'])->on('Account')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Location', function (Blueprint $table) {
            $table->dropForeign('fk_Location_Account1');
        });
    }
};
