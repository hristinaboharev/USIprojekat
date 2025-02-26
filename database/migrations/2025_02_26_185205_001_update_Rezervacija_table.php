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
        Schema::table('Rezervacija', function (Blueprint $table) {
            $table
                ->bigInteger('zaposleni_id')
                ->unsigned()
                ->after('soba_id');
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
        Schema::table('Rezervacija', function (Blueprint $table) {
            $table->dropColumn('zaposleni_id');
            $table->dropForeign('rezervacija_zaposleni_id_foreign');
        });
    }
};
