<?php

namespace App\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ListingRejectedNotification extends Notification
{
    use Queueable;

    public $listing;
    public $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct($listing, $reason)
    {
        $this->listing = $listing;
        $this->reason = $reason;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Refus de votre annonce - CampusShop')
                    ->greeting('Bonjour ' . $notifiable->pseudo . ' !')
                    ->line('Nous avons examiné votre annonce : "' . $this->listing->title . '".')
                    ->line('Malheureusement, elle ne respecte pas nos conditions de publication pour le motif suivant :')
                    ->line('**' . $this->reason . '**')
                    ->action('Modifier mon annonce', url(route('listings.edit', $this->listing->id)))
                    ->line('Vous pouvez la corriger et la soumettre à nouveau.')
                    ->line('Merci pour votre contribution à CampusShop !');
    }


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
