<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendTemporaryPassword extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(
        public string $plainTempPassword,
        public string $changeUrl,
        public int $minutes = 10
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Votre accès ROBSPORT Stocks')
            ->greeting('Bonjour '.$notifiable->name.' 👋')
            ->line("Voici votre **mot de passe temporaire** : **{$this->plainTempPassword}**")
            ->line("⚠️ Il expire dans **{$this->minutes} minutes**.")
            ->action('Changer mon mot de passe maintenant', $this->changeUrl)
            ->line("Si vous n’êtes pas à l’origine de cette création, ignorez cet email.");
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
