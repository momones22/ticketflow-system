<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReplyRequest;
use App\Models\Ticket;
use App\Notifications\TicketReplyAddedNotification;
use Illuminate\Http\RedirectResponse;

class TicketReplyController extends Controller
{
    public function store(ReplyRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('reply', $ticket);

        $reply = $ticket->replies()->create([
            'user_id' => $request->user()->id,
            'message' => $request->validated('message'),
        ]);

        if ($ticket->user_id !== $request->user()->id) {
            $ticket->customer->notify(new TicketReplyAddedNotification($ticket, $reply));
        }

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Reply added successfully.');
    }
}
