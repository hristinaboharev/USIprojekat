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
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('id', 'Zaposleni_id');
            $table->renameColumn('name', 'Ime');
            $table->renameColumn('email', 'Prezime');
            $table->renameColumn('email_verified_at', 'Email');
            $table->renameColumn('password', 'Password');
            $table->dropColumn('remember_token');
            $table->dropColumn('created_at');
            $table->dropColumn('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('Zaposleni_id', 'id');
            $table->renameColumn('Ime', 'name');
            $table->renameColumn('Prezime', 'email');
            $table->renameColumn('Email', 'email_verified_at');
            $table->renameColumn('Password', 'password');
            $table
                ->string('remember_token', 100)
                ->nullable()
                ->after('Password');
            $table
                ->timestamp('created_at')
                ->nullable()
                ->after('remember_token');
            $table
                ->timestamp('updated_at')
                ->nullable()
                ->after('created_at');
        });
    }
};
