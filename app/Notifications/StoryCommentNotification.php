<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class StoryCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public array $data) {}

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'story_comment',
            'story_id' => $this->data['story_id'],
            'story_title' => $this->data['story_title'],
            'comment_id' => $this->data['comment_id'],
            'by' => $this->data['by_username'],
            'excerpt' => $this->data['excerpt'],
        ];
    }

    public function toMail($notifiable)
{
    return (new MailMessage)
        ->subject("🩸 Nuevo comentario en tu hilo… algo se mueve")
        ->greeting("Hola {$notifiable->username},")
        ->line("Alguien ha vuelto a abrir tu hilo. Y no ha sido el viento.")
        ->line("")
        ->line("🕯️ **{$this->data['by_username']}** ha dejado un nuevo comentario:")
        ->line("“{$this->data['excerpt']}”")
        ->line("")
        ->line("No sabemos si deberías responder…")
        ->line("Pero ignorarlo podría ser peor.")
        ->line("")
        ->line("— HorrorHub")
        ->line("Donde las historias no descansan.");
}
}
