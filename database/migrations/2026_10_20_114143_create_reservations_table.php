<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Quem reservou
            $table->string('serial_number');
            $table->foreign('serial_number')->references('serial_number')->on('equipment')->onDelete('cascade'); // Qual o equipamento
            $table->dateTime('requested_start_date'); // Data/hora pretendida de início
            $table->dateTime('requested_end_date');   // Data/hora pretendida de fim
            $table->string('status')->default('pending'); // 'pending', 'approved', 'rejected', 'canceled'
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
