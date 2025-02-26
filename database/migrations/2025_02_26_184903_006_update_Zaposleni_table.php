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
        Schema::table('Zaposleni', function (Blueprint $table) {
            $table->string('Ime', 35)->change();
            $table->string('Prezime', 55)->change();
            $table->string('Password')->change();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Zaposleni', function (Blueprint $table) {
            $table->string('Ime', 255)->change();
            $table->string('Prezime', 255)->change();
            $table->string('Password')->change();

        });
    }
};
