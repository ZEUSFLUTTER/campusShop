<?php

namespace App\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

use Illuminate\Support\Facades\URL;


class AccessRequestNotification extends Notification
{
    use Queueable;

    public function __construct(public string $email, public string $matricule)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = URL::temporarySignedRoute(
            'register',
            now()->addHours(24),
            ['email' => $this->email, 'matricule' => $this->matricule]
        );

        return (new MailMessage)
            ->subject('Votre accès à CampusShop')
            ->greeting('Bonjour !')
            ->line('Votre demande d\'accès à la plateforme CampusShop a été validée.')
            ->line('Cliquez sur le bouton ci-dessous pour finaliser la création de votre compte.')
            ->action('Créer mon compte', $url)
            ->line('Ce lien expire dans 24 heures.')
            ->line('Si vous n\'avez pas fait cette demande, ignorez cet e-mail.');
    }
}
