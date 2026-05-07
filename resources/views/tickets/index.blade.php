<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-sky-600">{{ ucfirst($user->getRoleNames()->first() ?? 'Workspace') }}</p>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Support Ticket Queue</h2>
                <p class="mt-2 text-sm text-slate-500">
                    {{ $user->hasRole('customer') ? 'Track your submitted issues and reply to your support thread.' : 'Monitor assigned work, respond quickly, and keep every ticket moving.' }}
                </p>
            </div>

            @can('create', App\Models\Ticket::class)
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-300 transition hover:bg-slate-800">
                    Create Ticket
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm text-slate-500">Total tickets</div>
                <div class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['total'] }}</div>
            </div>
            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                <div class="text-sm text-amber-700">Open</div>
                <div class="mt-3 text-3xl font-semibold text-amber-900">{{ $stats['open'] }}</div>
            </div>
            <div class="rounded-3xl border border-sky-200 bg-sky-50 p-5 shadow-sm">
                <div class="text-sm text-sky-700">In progress</div>
                <div class="mt-3 text-3xl font-semibold text-sky-900">{{ $stats['in_progress'] }}</div>
            </div>
            <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                <div class="text-sm text-emerald-700">Closed</div>
                <div class="mt-3 text-3xl font-semibold text-emerald-900">{{ $stats['closed'] }}</div>
            </div>
        </div>

        <div class="mt-8 overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-lg font-semibold text-slate-900">Tickets</h3>
            </div>

            @if ($tickets->isEmpty())
                <div class="px-6 py-16 text-center">
                    <h4 class="text-lg font-semibold text-slate-900">No tickets yet</h4>
                    <p class="mt-2 text-sm text-slate-500">Once tickets are created, they’ll show up here with their current status and priority.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr class="text-left text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">
                                <th class="px-6 py-4">Ticket</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Priority</th>
                                <th class="px-6 py-4">Owner</th>
                                <th class="px-6 py-4">Assigned</th>
                                <th class="px-6 py-4">Updated</th>
                                <th class="px-6 py-4"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white text-sm">
                            @foreach ($tickets as $ticket)
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="px-6 py-5">
                                        <div class="font-semibold text-slate-900">{{ $ticket->title }}</div>
                                        <div class="mt-1 max-w-md text-slate-500">{{ str($ticket->description)->limit(90) }}</div>
                                    </td>
                                    <td class="px-6 py-5"><x-status-badge :status="$ticket->status" /></td>
                                    <td class="px-6 py-5"><x-priority-badge :priority="$ticket->priority" /></td>
                                    <td class="px-6 py-5 text-slate-600">{{ $ticket->customer->name }}</td>
                                    <td class="px-6 py-5 text-slate-600">{{ $ticket->agent?->name ?? 'Unassigned' }}</td>
                                    <td class="px-6 py-5 text-slate-500">{{ $ticket->updated_at->diffForHumans() }}</td>
                                    <td class="px-6 py-5 text-right">
                                        <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
