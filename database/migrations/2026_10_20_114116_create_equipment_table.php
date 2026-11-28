<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number')->unique(); // Número de série / Património (opcional, mas muito útil)
            $table->string('name');                      // Nome do equipamento (ex: Projetor Epson, Câmara Canon)
            $table->text('description')->nullable();     // Descrição, especificações ou observações
            $table->string('category')->nullable();      // Categoria (ex: Audiovisual, Informática)
            $table->string('status')->default('available'); // Estado: 'available', 'borrowed', 'reserved', 'maintenance'
            $table->string('image')->nullable();         // Caminho da imagem/fotografia do equipamento
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
