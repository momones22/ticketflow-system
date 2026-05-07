<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketReplyAddedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Ticket $ticket, public TicketReply $reply)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New reply on your ticket')
            ->greeting("Hello {$notifiable->name},")
            ->line("There is a new reply on \"{$this->ticket->title}\".")
            ->line('Latest message: '.str($this->reply->message)->limit(120))
            ->action('View ticket', route('tickets.show', $this->ticket))
            ->line('We sent this from the queue so support updates stay responsive.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'reply_id' => $this->reply->id,
            'message' => 'A new reply was added to your ticket.',
        ];
    }
}
