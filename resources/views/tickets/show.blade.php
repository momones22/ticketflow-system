<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <x-status-badge :status="$ticket->status" />
                    <x-priority-badge :priority="$ticket->priority" />
                </div>
                <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $ticket->title }}</h2>
                <p class="mt-2 text-sm text-slate-500">
                    Submitted by {{ $ticket->customer->name }} {{ $ticket->created_at->diffForHumans() }}
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                @can('update', $ticket)
                    <a href="{{ route('tickets.edit', $ticket) }}" class="rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">
                        Edit Ticket
                    </a>
                @endcan

                @can('delete', $ticket)
                    <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Delete this ticket?');">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-full bg-rose-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose-500">
                            Delete
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[1.35fr_.85fr] lg:px-8">
        <div class="space-y-8">
            <section class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Ticket Details</h3>
                <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $ticket->description }}</p>

                @if ($ticket->attachments->isNotEmpty())
                    <div class="mt-8">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Attachments</h4>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($ticket->attachments as $attachment)
                                <a href="{{ $attachment->url }}" target="_blank" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">
                                    {{ basename($attachment->file_path) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            <section class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-slate-900">Replies</h3>
                    <span class="text-sm text-slate-500">{{ $ticket->replies->count() }} total</span>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($ticket->replies as $reply)
                        <article class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $reply->user->name }}</div>
                                    <div class="text-xs uppercase tracking-[0.24em] text-slate-400">{{ ucfirst($reply->user->getRoleNames()->first() ?? 'User') }}</div>
                                </div>
                                <div class="text-sm text-slate-500">{{ $reply->created_at->diffForHumans() }}</div>
                            </div>
                            <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $reply->message }}</p>
                        </article>
                    @empty
                        <div class="rounded-3xl border border-dashed border-slate-300 px-6 py-10 text-center text-sm text-slate-500">
                            No replies yet.
                        </div>
                    @endforelse
                </div>

                @can('reply', $ticket)
                    <form method="POST" action="{{ route('tickets.replies.store', $ticket) }}" class="mt-8 border-t border-slate-200 pt-8">
                        @csrf
                        <x-input-label for="message" value="Add reply" />
                        <textarea id="message" name="message" rows="5" class="mt-2 block w-full rounded-2xl border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />

                        <div class="mt-4">
                            <x-primary-button>Post Reply</x-primary-button>
                        </div>
                    </form>
                @endcan
            </section>
        </div>

        <aside class="space-y-8">
            <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Ownership</h3>
                <dl class="mt-5 space-y-4 text-sm text-slate-600">
                    <div>
                        <dt class="font-medium text-slate-500">Customer</dt>
                        <dd class="mt-1 text-slate-900">{{ $ticket->customer->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Assigned agent</dt>
                        <dd class="mt-1 text-slate-900">{{ $ticket->agent?->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Created</dt>
                        <dd class="mt-1 text-slate-900">{{ $ticket->created_at->format('M d, Y h:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Updated</dt>
                        <dd class="mt-1 text-slate-900">{{ $ticket->updated_at->format('M d, Y h:i A') }}</dd>
                    </div>
                </dl>
            </section>

            @can('assign', $ticket)
                <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Assign Ticket</h3>
                    <form method="POST" action="{{ route('tickets.assign', $ticket) }}" class="mt-5">
                        @csrf
                        <x-input-label for="assigned_to" value="Agent" />
                        <select id="assigned_to" name="assigned_to" class="mt-2 block w-full rounded-2xl border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="">Choose an agent</option>
                            @foreach ($agents as $agent)
                                <option value="{{ $agent->id }}" @selected(old('assigned_to', $ticket->assigned_to) == $agent->id)>
                                    {{ $agent->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />

                        <div class="mt-4">
                            <x-primary-button>Assign</x-primary-button>
                        </div>
                    </form>
                </section>
            @endcan

            <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Lifecycle Notes</h3>
                <ul class="mt-5 space-y-3 text-sm leading-6 text-slate-600">
                    <li>Open tickets are newly submitted and waiting for active handling.</li>
                    <li>In progress tickets are currently assigned and being worked.</li>
                    <li>Closed tickets are complete and locked to resolution state.</li>
                </ul>
            </section>
        </aside>
    </div>
</x-app-layout>
