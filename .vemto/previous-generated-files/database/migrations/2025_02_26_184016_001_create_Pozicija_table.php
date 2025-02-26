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
        Schema::create('Pozicija', function (Blueprint $table) {
            $table
                ->bigInteger('PozicijaId')
                ->unsigned()
                ->autoIncrement();
            $table->string('NazivPozicije');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Pozicija');
    }
};
