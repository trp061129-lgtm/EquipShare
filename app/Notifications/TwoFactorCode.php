<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email com o código de verificação em dois passos (2FA).
 * É enviado de imediato (sem fila), para o código chegar logo.
 */
class TwoFactorCode extends Notification
{
    use Queueable;

    public function __construct(private string $code)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('EquipShare - Código de verificação')
            ->greeting('Olá ' . $notifiable->name . ',')
            ->line('O seu código de verificação é:')
            ->line('**' . $this->code . '**')
            ->line('O código é válido durante 10 minutos.')
            ->line('Se não tentou iniciar sessão, recomendamos que altere a sua palavra-passe.');
    }
}
