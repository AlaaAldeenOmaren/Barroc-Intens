<x-layouts.app>
<x-main-nav />
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <h2 class="text-2xl font-semibold">Storing melden</h2>

    <form method="POST" action="{{ route('sales.store') }}" class="grid gap-5 md:max-w-2xl">
        @csrf

        <div class="grid gap-2">
            <label for="company_id" class="font-medium">Klant</label>
            <select id="company_id" name="company_id" class="h-12 rounded-lg border px-3">
                <option value="">Kies een bedrijf</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}" @selected(old('company_id', $companyId) == $company->id)>{{ $company->name }}</option>
                @endforeach
            </select>
            @error('company_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-2">
            <label for="product_id" class="font-medium">Koffiemachine (optioneel)</label>
            <select id="product_id" name="product_id" class="h-12 rounded-lg border px-3">
                <option value="">Geen machine gekozen</option>
                @foreach ($machines as $machine)
                    <option value="{{ $machine->id }}" @selected(old('product_id') == $machine->id)>{{ $machine->name }}</option>
                @endforeach
            </select>
            @error('product_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <fieldset class="grid gap-2">
            <legend class="font-medium">Prioriteit</legend>
            <div class="flex flex-wrap gap-2">
                @foreach (['low' => 'Laag', 'normal' => 'Normaal', 'high' => 'Hoog'] as $value => $label)
                    <label class="flex h-12 cursor-pointer items-center gap-2 rounded-lg border px-5">
                        <input type="radio" name="priority" value="{{ $value }}" @checked(old('priority', 'normal') === $value)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
            @error('priority') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </fieldset>

        <div class="grid gap-2">
            <label for="description" class="font-medium">Omschrijving van de storing</label>
            <textarea id="description" name="description" rows="5" maxlength="1000" class="rounded-lg border px-4 py-3">{{ old('description') }}</textarea>
            @error('description') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="h-12 rounded-lg bg-black px-6 text-white">Storing melden</button>
            <a href="{{ route('sales.index') }}" class="flex h-12 items-center rounded-lg border px-5">Annuleren</a>
        </div>
    </form>
</main>
</x-layouts.app>
