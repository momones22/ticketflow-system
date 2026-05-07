@csrf

<div class="grid gap-6">
    <div>
        <x-input-label for="title" value="Title" />
        <x-text-input id="title" name="title" type="text" class="mt-2 block w-full" :value="old('title', $ticket->title ?? '')" required />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="6" class="mt-2 block w-full rounded-2xl border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">{{ old('description', $ticket->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <x-input-label for="priority" value="Priority" />
            <select id="priority" name="priority" class="mt-2 block w-full rounded-2xl border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                @foreach ($priorities as $priority)
                    <option value="{{ $priority }}" @selected(old('priority', $ticket->priority ?? 'medium') === $priority)>
                        {{ str($priority)->headline() }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('priority')" class="mt-2" />
        </div>

        @isset($ticket)
            <div>
                <x-input-label for="status" value="Status" />
                <select id="status" name="status" class="mt-2 block w-full rounded-2xl border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $ticket->status) === $status)>
                            {{ str($status)->replace('_', ' ')->headline() }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-2" />
            </div>
        @endisset
    </div>

    <div>
        <x-input-label for="attachments" value="Attachments" />
        <input id="attachments" name="attachments[]" type="file" multiple class="mt-2 block w-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-3 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
        <p class="mt-2 text-xs text-slate-500">Accepted: JPG, PNG, PDF, DOC, DOCX, TXT up to 5 MB each.</p>
        <x-input-error :messages="$errors->get('attachments')" class="mt-2" />
        <x-input-error :messages="$errors->get('attachments.*')" class="mt-2" />
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>
    <a href="{{ route('tickets.index') }}" class="text-sm font-medium text-slate-500 transition hover:text-slate-700">Cancel</a>
</div>
