<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unavailabilities', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number'); // Qual equipamento
            $table->foreign('serial_number')->references('serial_number')->on('equipment')->onDelete('cascade');
            $table->string('reason'); // Razão: 'maintenance' (manutenção), 'damaged' (danificado), 'lost' (perdido), etc.
            $table->text('description')->nullable(); // Detalhes do motivo/avaria
            $table->dateTime('start_date'); // Data/hora de início da indisponibilidade
            $table->dateTime('end_date')->nullable(); // Data/hora prevista ou real de conclusão
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unavailabilities');
    }
};
