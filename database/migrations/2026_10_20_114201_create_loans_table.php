<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->nullable()->constrained()->onDelete('set null'); // Origem (opcional)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Quem levou o equipamento
            $table->string('serial_number'); // O equipamento emprestado
            $table->foreign('serial_number')->references('serial_number')->on('equipment')->onDelete('cascade');
            $table->dateTime('borrowed_at'); // Data real de saída
            $table->dateTime('expected_return_at'); // Data prevista de entrega
            $table->string('status')->default('active'); // 'active', 'returned', 'overdue'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
