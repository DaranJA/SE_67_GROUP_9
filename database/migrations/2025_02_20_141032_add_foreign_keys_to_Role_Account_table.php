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
        Schema::table('Role_Account', function (Blueprint $table) {
            $table->foreign(['idAccount'], 'fk_Role_Account_Account1')->references(['idAccount'])->on('Account')->onUpdate('NO ACTION')->onDelete('NO ACTION');
            $table->foreign(['idRole'], 'fk_Role_Account_Role')->references(['idRole'])->on('Role')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Role_Account', function (Blueprint $table) {
            $table->dropForeign('fk_Role_Account_Account1');
            $table->dropForeign('fk_Role_Account_Role');
        });
    }
};
