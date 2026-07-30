<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
        ]);

        return (new MailMessage)
            ->subject('Redefinição de Senha - '.config('app.name'))
            ->line('Você recebeu este e-mail porque solicitou uma redefinição de senha.')
            ->action('Redefinir Senha', $url)
            ->line('Este link de redefinição de senha expirará em '.config('auth.passwords.users.expire').' minuto(s).')
            ->line('Se você não solicitou uma redefinição de senha, ignore este e-mail.');
    }
}
