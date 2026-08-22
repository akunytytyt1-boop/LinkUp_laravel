<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMatchNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $partnerName;

    /**
     * Create a new notification instance.
     */
    public function __construct($partnerName)
    {
        $this->partnerName = $partnerName;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        // Kita simpan notifikasinya di database saja
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => "🎉 IT'S A MATCH! You and {$this->partnerName} liked each other.",
            'url' => route('matches'),
            'icon' => '❤️'
        ];
    }
}