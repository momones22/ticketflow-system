<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketCreatedNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Ticket::class);

        $user = $request->user();

        $scope = Ticket::query()
            ->with(['customer', 'agent'])
            ->when($user->hasRole('customer'), fn ($query) => $query->where('user_id', $user->id))
            ->when($user->hasRole('agent'), fn ($query) => $query->where('assigned_to', $user->id));

        return view('tickets.index', [
            'tickets' => (clone $scope)->latest()->paginate(10),
            'stats' => [
                'total' => (clone $scope)->count(),
                'open' => (clone $scope)->where('status', Ticket::STATUS_OPEN)->count(),
                'in_progress' => (clone $scope)->where('status', Ticket::STATUS_IN_PROGRESS)->count(),
                'closed' => (clone $scope)->where('status', Ticket::STATUS_CLOSED)->count(),
            ],
            'user' => $user,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Ticket::class);

        return view('tickets.create', [
            'priorities' => Ticket::priorities(),
        ]);
    }

    public function store(TicketRequest $request): RedirectResponse
    {
        $this->authorize('create', Ticket::class);

        $ticket = Ticket::create([
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'priority' => $request->validated('priority'),
            'status' => Ticket::STATUS_OPEN,
            'user_id' => $request->user()->id,
        ]);

        $this->storeAttachments($ticket, $request);

        $recipients = User::role(['admin', 'agent'])->get();

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new TicketCreatedNotification($ticket));
        }

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        $ticket->load(['customer', 'agent', 'attachments', 'replies.user']);

        return view('tickets.show', [
            'ticket' => $ticket,
            'priorities' => Ticket::priorities(),
            'statuses' => Ticket::statuses(),
            'agents' => User::role('agent')->orderBy('name')->get(),
        ]);
    }

    public function edit(Ticket $ticket): View
    {
        $this->authorize('update', $ticket);

        return view('tickets.edit', [
            'ticket' => $ticket,
            'priorities' => Ticket::priorities(),
            'statuses' => Ticket::statuses(),
        ]);
    }

    public function update(TicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('update', $ticket);

        $validated = $request->validated();

        if (($validated['status'] ?? null) === Ticket::STATUS_CLOSED) {
            $this->authorize('close', $ticket);
        }

        $ticket->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => $validated['status'],
        ]);

        $this->storeAttachments($ticket, $request);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Ticket updated successfully.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $this->authorize('delete', $ticket);

        $ticket->load('attachments');

        foreach ($ticket->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('status', 'Ticket deleted successfully.');
    }

    private function storeAttachments(Ticket $ticket, TicketRequest $request): void
    {
        if (! $request->hasFile('attachments')) {
            return;
        }

        foreach ($request->file('attachments') as $file) {
            $ticket->attachments()->create([
                'file_path' => $file->store('tickets', 'public'),
            ]);
        }
    }
}
