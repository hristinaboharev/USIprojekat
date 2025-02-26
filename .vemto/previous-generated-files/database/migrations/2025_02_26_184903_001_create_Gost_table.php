<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Gost', function (Blueprint $table) {
            $table
                ->bigInteger('GostId')
                ->unsigned()
                ->autoIncrement();
            $table->string('Ime', 35);
            $table->string('Prezime', 55);
            $table->string('Email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Gost');
    }
};
