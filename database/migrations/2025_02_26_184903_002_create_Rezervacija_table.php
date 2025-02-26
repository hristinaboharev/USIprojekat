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
        Schema::create('Rezervacija', function (Blueprint $table) {
            $table
                ->bigInteger('RezervacijaId')
                ->unsigned()
                ->autoIncrement();
            $table->dateTime('DatumPrijave');
            $table->dateTime('DatumOdjave');
            $table->integer('Status');
            $table->bigInteger('gost_id')->unsigned();
            $table->bigInteger('soba_id')->unsigned();
            $table->bigInteger('zaposleni_id')->unsigned();

            $table
                ->foreign('gost_id')
                ->references('GostId')
                ->on('Gost')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table
                ->foreign('soba_id')
                ->references('SobaId')
                ->on('Soba')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table
                ->foreign('zaposleni_id')
                ->references('Zaposleni_id')
                ->on('users')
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
        Schema::dropIfExists('Rezervacija');
    }
};
