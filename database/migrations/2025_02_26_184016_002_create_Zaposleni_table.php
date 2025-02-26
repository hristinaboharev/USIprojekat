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
        Schema::create('Zaposleni', function (Blueprint $table) {
            $table
                ->bigInteger('ZaposleniId')
                ->unsigned()
                ->autoIncrement();
            $table->string('Ime');
            $table->string('Prezime');
            $table->string('Password');

            $table->bigInteger('pozicija_id')->unsigned();

            $table
                ->foreign('pozicija_id')
                ->references('PozicijaId')
                ->on('Pozicija')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Zaposleni');
    }
};
