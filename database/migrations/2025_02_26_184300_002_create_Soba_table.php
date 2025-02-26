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
        Schema::create('Soba', function (Blueprint $table) {
            $table
                ->bigInteger('SobaId')
                ->unsigned()
                ->autoIncrement();
            $table->decimal('Cena');
            $table->bigInteger('tip_sobe_id')->unsigned();

            $table
                ->foreign('tip_sobe_id')
                ->references('TipSobeId')
                ->on('TipSobe')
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
        Schema::dropIfExists('Soba');
    }
};
