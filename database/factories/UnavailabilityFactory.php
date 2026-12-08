<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

class UnavailabilityFactory extends Factory
{
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-2 months', 'now');
        return [
            'serial_number' => fn () => Equipment::factory()->create()->serial_number,
            // Motivos aceites pelo formulário: maintenance, damaged ou lost
            'reason' => $reason = fake()->randomElement(['maintenance', 'maintenance', 'damaged']),
            'description' => fake()->randomElement($reason === 'damaged' ? [
                'Não liga. Enviado para diagnóstico ao fornecedor.',
                'Ecrã com fissura no canto inferior. Aguarda peça de substituição.',
                'Bateria já não segura carga. Pedida bateria nova.',
                'Caiu durante uma saída de campo; a caixa ficou rachada.',
            ] : [
                'Revisão anual e limpeza dos contactos.',
                'Calibração dos sensores antes do início do semestre.',
                'Atualização do sistema e reposição da configuração da universidade.',
                'Substituição da lâmpada e limpeza do filtro de ar.',
            ]),
            'start_date' => $startDate,
            'end_date' => fake()->optional(0.7)->dateTimeBetween($startDate, '+2 weeks')
        ];
    }
}
