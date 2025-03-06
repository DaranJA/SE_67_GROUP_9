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
        Schema::create('Account', function (Blueprint $table) {
            $table->id('idAccount'); // ใช้ id() เพื่อให้ Laravel เข้าใจว่าเป็น Primary Key และ Auto Increment
            $table->string('username', 45);
            $table->string('phonenumber', 45);
            $table->string('email', 45);
            $table->string('password', 100);
            $table->enum('isAdmin', ['0', '1']);
            $table->string('fname', 45);
            $table->string('lname', 45);
            $table->string('picture', 100)->nullable();
            $table->string('description', 45)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Account');
    }
};
