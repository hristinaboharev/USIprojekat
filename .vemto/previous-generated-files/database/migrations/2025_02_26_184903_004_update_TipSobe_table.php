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
        Schema::table('TipSobe', function (Blueprint $table) {
            $table->string('TipSobe', 65)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('TipSobe', function (Blueprint $table) {
            $table->string('TipSobe', 255)->change();
        });
    }
};
