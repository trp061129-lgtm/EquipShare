<?php

namespace App\Notifications;

use App\Models\Loan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Aviso de devolução enviado ao utilizador que tem o equipamento:
 * - 'due': a data prevista de entrega é nas próximas 24 horas;
 * - 'overdue': a data prevista já passou.
 */
class ReturnReminder extends Notification
{
    use Queueable;

    public const DUE = 'due';
    public const OVERDUE = 'overdue';

    public function __construct(public Loan $loan, public string $type)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $equipment = $this->loan->equipment?->name ?? $this->loan->serial_number;
        $deadline = $this->loan->expected_return_at->format('d/m/Y \à\s H:i');

        $message = (new MailMessage)->greeting('Olá ' . $notifiable->name . ',');

        if ($this->type === self::OVERDUE) {
            $message->subject('EquipShare - Devolução em atraso')
                ->line("O prazo para devolver o equipamento **{$equipment}** terminou a {$deadline}.")
                ->line('Por favor, devolva-o o mais depressa possível, para que outras pessoas o possam usar.');
        } else {
            $message->subject('EquipShare - Devolução amanhã')
                ->line("Lembramos que o equipamento **{$equipment}** deve ser devolvido até {$deadline}.");
        }

        return $message
            ->action('Ver as minhas reservas e empréstimos', route('reservations.index'))
            ->line('Se já devolveu o equipamento, ignore esta mensagem.');
    }
}
