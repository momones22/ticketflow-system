<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Dashboard</h2>
            <p class="mt-1 text-sm text-slate-500">Use the Tickets menu to manage your queue.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-slate-600">TicketFlow routes the main dashboard through your ticket list.</p>
            <a href="{{ route('dashboard') }}" class="mt-4 inline-flex rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                Open tickets
            </a>
        </div>
    </div>
</x-app-layout>
