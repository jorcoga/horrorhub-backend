<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewsCommentNotification extends Notification implements ShouldQueue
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
            'type' => 'news_comment',
            'news_id' => $this->data['news_id'],
            'news_title' => $this->data['news_title'],
            'comment_id' => $this->data['comment_id'],
            'by' => $this->data['by_username'],
            'excerpt' => $this->data['excerpt'],
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("📰 Han comentado tu noticia… y no es buena señal")
            ->greeting("Hola {$notifiable->username},")
            ->line("Tu noticia ha vuelto a despertar interés.")
            ->line("")
            ->line("🩸 **{$this->data['by_username']}** ha escrito:")
            ->line("“{$this->data['excerpt']}”")
            ->line("")
            ->line("Las noticias pasan.")
            ->line("Los comentarios permanecen.")
            ->line("")
            ->line("— HorrorHub");
    }
}
