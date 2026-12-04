<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nieuwe offerte</title>
    @vite(['resources/css/app.css'])
</head>
<body>
<x-header></x-header>
<x-main-nav></x-main-nav>
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <h2 class="text-2xl font-semibold">Nieuwe offerte</h2>

    <form method="POST" action="{{ route('quotes.store') }}" class="grid gap-5 md:max-w-2xl">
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
            <label for="product_id" class="font-medium">Koffiemachine</label>
            <select id="product_id" name="product_id" class="h-12 rounded-lg border px-3">
                <option value="">Kies een machine</option>
                @foreach ($machines as $machine)
                    <option value="{{ $machine->id }}" @selected(old('product_id') == $machine->id)>{{ $machine->name }} - € {{ number_format($machine->price, 2, ',', '.') }} per maand</option>
                @endforeach
            </select>
            @error('product_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-2">
            <label for="quantity" class="font-medium">Aantal machines</label>
            <input id="quantity" name="quantity" type="number" min="1" max="999" value="{{ old('quantity', 1) }}" class="h-12 rounded-lg border px-4">
            @error('quantity') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-2">
            <label for="bean_product_id" class="font-medium">Koffiebonen</label>
            <select id="bean_product_id" name="bean_product_id" class="h-12 rounded-lg border px-3">
                <option value="">Kies koffiebonen</option>
                @foreach ($beans as $bean)
                    <option value="{{ $bean->id }}" @selected(old('bean_product_id') == $bean->id)>{{ $bean->name }} - € {{ number_format($bean->price, 2, ',', '.') }} per kg</option>
                @endforeach
            </select>
            @error('bean_product_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-2">
            <label class="flex items-center gap-3 font-medium">
                <input type="checkbox" name="maintenance_contract" value="1" class="size-5" @checked(old('maintenance_contract'))>
                Onderhoudscontract
            </label>
            <select name="maintenance_visits_per_year" class="h-12 rounded-lg border px-3">
                <option value="">Aantal keer per jaar</option>
                @foreach ([3, 5] as $visits)
                    <option value="{{ $visits }}" @selected(old('maintenance_visits_per_year') == $visits)>{{ $visits }} keer per jaar</option>
                @endforeach
            </select>
            @error('maintenance_visits_per_year') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="h-12 rounded-lg bg-black px-6 text-white">Offerte aanmaken</button>
            <a href="{{ route('quotes.index') }}" class="flex h-12 items-center rounded-lg border px-6">Annuleren</a>
        </div>
    </form>
</main>
<x-footer></x-footer>
</body>
</html>
