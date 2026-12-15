<x-layouts.app>
<x-main-nav />
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <h2 class="text-2xl font-semibold">Storing #{{ $ticket->id }} bewerken</h2>

    <form method="POST" action="{{ route('sales.update', $ticket->id) }}" class="grid gap-5 md:max-w-2xl">
        @csrf
        @method('PUT')

        <div class="grid gap-2">
            <span class="font-medium">Klant</span>
            <p class="flex h-12 items-center rounded-lg bg-gray-100 px-4">{{ $ticket->company?->name ?? '-' }}</p>
        </div>

        <div class="grid gap-2">
            <label for="product_id" class="font-medium">Koffiemachine (optioneel)</label>
            <select id="product_id" name="product_id" class="h-12 rounded-lg border px-3">
                <option value="">Geen machine gekozen</option>
                @foreach ($machines as $machine)
                    <option value="{{ $machine->id }}" @selected(old('product_id', $ticket->product_id) == $machine->id)>{{ $machine->name }}</option>
                @endforeach
            </select>
            @error('product_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-2">
            <label for="type" class="font-medium">Soort</label>
            <select id="type" name="type" class="h-12 rounded-lg border px-3">
                @foreach (['breakdown' => 'Storing', 'periodic_maintenance' => 'Periodiek onderhoud'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $ticket->type) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('type') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <fieldset class="grid gap-2">
            <legend class="font-medium">Prioriteit</legend>
            <div class="flex flex-wrap gap-2">
                @foreach (['low' => 'Laag', 'normal' => 'Normaal', 'high' => 'Hoog'] as $value => $label)
                    <label class="flex h-12 cursor-pointer items-center gap-2 rounded-lg border px-5">
                        <input type="radio" name="priority" value="{{ $value }}" @checked(old('priority', $ticket->priority) === $value)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
            @error('priority') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </fieldset>

        <fieldset class="grid gap-2">
            <legend class="font-medium">Status</legend>
            <div class="flex flex-wrap gap-2">
                @foreach (['new' => 'Nieuw', 'scheduled' => 'Ingepland', 'completed' => 'Afgehandeld'] as $value => $label)
                    <label class="flex h-12 cursor-pointer items-center gap-2 rounded-lg border px-5">
                        <input type="radio" name="status" value="{{ $value }}" @checked(old('status', $ticket->status) === $value)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
            @error('status') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </fieldset>

        <div class="grid gap-2">
            <label for="scheduled_at" class="font-medium">Ingepland op (alleen bij status Ingepland)</label>
            <input id="scheduled_at" name="scheduled_at" type="datetime-local"
                   value="{{ old('scheduled_at', $ticket->scheduled_at?->format('Y-m-d\TH:i')) }}" class="h-12 rounded-lg border px-4">
            @error('scheduled_at') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-2">
            <label for="description" class="font-medium">Omschrijving</label>
            <textarea id="description" name="description" rows="5" maxlength="1000" class="rounded-lg border px-4 py-3">{{ old('description', $ticket->description) }}</textarea>
            @error('description') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="h-12 rounded-lg bg-black px-6 text-white">Opslaan</button>
            <a href="{{ route('sales.show', $ticket->id) }}" class="flex h-12 items-center rounded-lg border px-5">Annuleren</a>
        </div>
    </form>
</main>
</x-layouts.app>
