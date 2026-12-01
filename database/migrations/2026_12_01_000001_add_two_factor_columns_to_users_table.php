<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Colunas para a autenticação de dois fatores (código enviado por email).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('two_factor_enabled')->default(false)->after('role'); // Ativado pelo utilizador no perfil
            $table->string('two_factor_code')->nullable()->after('two_factor_enabled'); // Código atual (guardado com hash)
            $table->timestamp('two_factor_expires_at')->nullable()->after('two_factor_code'); // Validade do código
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['two_factor_enabled', 'two_factor_code', 'two_factor_expires_at']);
        });
    }
};
