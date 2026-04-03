<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\CalendarEvent;
class EventReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public CalendarEvent $event) {}

    public function via($notifiable)
    {
        return ['mail']; // depois podemos adicionar 'database', 'broadcast', etc.
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Lembrete de evento: ' . $this->event->title)
            ->line('Você tem um evento agendado.')
            ->line('Título: ' . $this->event->title)
            ->line('Data: ' . $this->event->start_at->format('d/m/Y H:i'))
            ->action('Ver no CRM', url('/calendar'))
            ->line('Obrigado por usar o CRM.');
    }
}

