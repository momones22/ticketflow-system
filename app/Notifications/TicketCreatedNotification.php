<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Ticket $ticket)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New support ticket created')
            ->greeting("Hello {$notifiable->name},")
            ->line("A new ticket, \"{$this->ticket->title}\", has been submitted.")
            ->line('Priority: '.str($this->ticket->priority)->headline())
            ->action('Review ticket', route('tickets.show', $this->ticket))
            ->line('TicketFlow queued this email automatically.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'title' => $this->ticket->title,
            'message' => 'A new support ticket was created.',
        ];
    }
}
