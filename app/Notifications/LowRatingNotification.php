<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LowRatingNotification extends Notification
{
    use Queueable;

    public $feedback;
    public $user;

    /**
     * Create a new notification instance.
     */
    public function __construct($user, $feedback)
    {
        $this->feedback = $feedback;
        $this->user = $user;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable){
        return [
            'username' => $this->user->name, 
            'rating' => $this->feedback->rating,
            'comment' => $this->feedback->comment,
            'customer_detail' => $this->feedback->customer_detail,
            'user_id' => $this->feedback->user_id,
            'feedback_id' => $this->feedback->id,
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    
}
