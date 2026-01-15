<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ThreadCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public array $payload // ['thread_id','thread_title','comment_id','comment_excerpt','by_username']
    ) {}

    public function via($notifiable)
    {
        // database siempre; mail solo si el usuario lo tiene activado (luego te explico)
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'thread_comment',
            'thread_id' => $this->payload['thread_id'],
            'thread_title' => $this->payload['thread_title'],
            'comment_id' => $this->payload['comment_id'],
            'by' => $this->payload['by_username'],
            'excerpt' => $this->payload['comment_excerpt'],
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("Te han respondido en: {$this->payload['thread_title']}")
            ->greeting("Ey {$notifiable->username},")
            ->line("{$this->payload['by_username']} ha dejado un comentario en tu hilo.")
            ->line("“{$this->payload['comment_excerpt']}”")
            ->action('Ver respuesta', url("/threads/{$this->payload['thread_id']}"))
            ->line("Si no era tu día, mala suerte: el horror no espera.");
    }
}
