<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // O login passa a ser feito pelo Auth0: guarda-se o identificador do Auth0 ("sub")
    // e saem a palavra-passe e o código por email (a verificação em dois passos é a do Auth0)
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('auth0_id')->nullable()->unique()->after('email');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['password', 'two_factor_enabled', 'two_factor_code', 'two_factor_expires_at']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->after('email_verified_at');
            $table->boolean('two_factor_enabled')->default(false)->after('role');
            $table->string('two_factor_code')->nullable()->after('two_factor_enabled');
            $table->timestamp('two_factor_expires_at')->nullable()->after('two_factor_code');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['auth0_id']);
            $table->dropColumn('auth0_id');
        });
    }
};
