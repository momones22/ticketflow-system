<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-sky-600">Customer intake</p>
            <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Create Support Ticket</h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
            <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
                @include('tickets.partials.form', ['submitLabel' => 'Submit Ticket'])
            </form>
        </div>
    </div>
</x-app-layout>
