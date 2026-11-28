<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devolutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->onDelete('cascade'); // Empréstimo correspondente
            $table->dateTime('returned_at'); // Data e hora exatas da devolução
            $table->string('condition_on_return')->default('good'); // 'good', 'damaged', 'maintenance'
            $table->text('observations')->nullable(); // Notas sobre o estado ou danos encontrados
            $table->foreignId('received_by_user_id')->nullable()->constrained('users')->onDelete('set null'); // Admin que recebeu
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devolutions');
    }
};
