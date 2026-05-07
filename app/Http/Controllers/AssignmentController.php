<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketAssignedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssignmentController extends Controller
{
    public function store(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('assign', $ticket);

        $validated = $request->validate([
            'assigned_to' => ['required', Rule::exists('users', 'id')],
        ]);

        $agent = User::role('agent')->findOrFail($validated['assigned_to']);

        $ticket->update([
            'assigned_to' => $agent->id,
            'status' => $ticket->status === Ticket::STATUS_CLOSED ? Ticket::STATUS_CLOSED : Ticket::STATUS_IN_PROGRESS,
        ]);

        $agent->notify(new TicketAssignedNotification($ticket));

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Ticket assigned successfully.');
    }
}
