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
        Schema::create(' Book_Studio', function (Blueprint $table) {
            $table->integer('id Book_Studio', true);
            $table->date('date');
            $table->enum('time', ['08.00-12.00', '13.00-17.00', '08.00-17.00']);
            $table->enum('status', ['complete', 'decline', 'pending']);
            $table->string('description_status', 45)->nullable();
            $table->integer('idChef')->index('fk_ Book_Studio_Chef1_idx');
            $table->float('amount', 10, 0);
            $table->integer('idStudio_Kitchen')->nullable()->index('fk_ Book_Studio_Studio_Kitchen1_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists(' Book_Studio');
    }
};
