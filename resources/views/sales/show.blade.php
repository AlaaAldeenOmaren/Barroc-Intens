<x-layouts.app>
<x-main-nav />
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h2 class="text-2xl font-semibold">{{ $ticket->typeLabel() }} #{{ $ticket->id }}</h2>
        <div class="flex gap-2">
            <a href="{{ route('sales.index') }}" class="flex h-12 items-center rounded-lg border px-5">Terug</a>
            @if (in_array(auth()->user()?->role?->name, ['Admin', 'Sales', 'Klantenservice'], true))
                <a href="{{ route('sales.edit', $ticket->id) }}" class="flex h-12 items-center rounded-lg bg-black px-5 text-white">Bewerken</a>
            @endif
        </div>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-green-100 p-3 text-green-800">{{ session('status') }}</p>
    @endif

    <dl class="grid gap-4 rounded-xl border p-5 md:grid-cols-2">
        <div>
            <dt class="text-sm text-gray-500">Bedrijf</dt>
            <dd class="font-medium">
                @if ($ticket->company)
                    <a href="{{ route('companies.show', $ticket->company) }}" class="underline">{{ $ticket->company->name }}</a>
                @else
                    -
                @endif
            </dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Machine</dt>
            <dd class="font-medium">{{ $ticket->product?->name ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Soort</dt>
            <dd class="font-medium">{{ $ticket->typeLabel() }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Prioriteit</dt>
            <dd class="font-medium">{{ $ticket->priorityLabel() }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Status</dt>
            <dd class="font-medium">{{ $ticket->statusLabel() }}</dd>
        </div>
        @if ($ticket->status === 'scheduled')
            <div>
                <dt class="text-sm text-gray-500">Ingepland op</dt>
                <dd class="font-medium">{{ $ticket->scheduled_at?->format('d-m-Y H:i') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Monteur</dt>
                <dd class="font-medium">{{ $ticket->technicianName() ?? 'Nog geen monteur' }}</dd>
            </div>
        @endif
        <div>
            <dt class="text-sm text-gray-500">Gemeld door</dt>
            <dd class="font-medium">{{ $ticket->user?->name ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Gemeld op</dt>
            <dd class="font-medium">{{ $ticket->created_at?->timezone('Europe/Amsterdam')->format('d-m-Y H:i') }}</dd>
        </div>
        <div class="md:col-span-2">
            <dt class="text-sm text-gray-500">Omschrijving</dt>
            <dd class="whitespace-pre-line">{{ $ticket->description }}</dd>
        </div>
    </dl>

    <section class="grid gap-4">
        <h3 class="text-xl font-semibold">Notities</h3>

        @if (in_array(auth()->user()?->role?->name, ['Admin', 'Sales', 'Klantenservice'], true))
            <form method="POST" action="{{ route('sales.notes.store', $ticket) }}" class="grid gap-2 md:max-w-2xl">
                @csrf
                <label for="note" class="font-medium">Nieuwe notitie</label>
                <textarea id="note" name="note" rows="3" maxlength="1000" class="rounded-lg border px-4 py-3">{{ old('note') }}</textarea>
                @error('note') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                <div>
                    <button type="submit" class="h-12 rounded-lg bg-black px-6 text-white">Notitie toevoegen</button>
                </div>
            </form>
        @endif

        <x-ticket-notes :ticket="$ticket" />
    </section>
</main>
</x-layouts.app>
