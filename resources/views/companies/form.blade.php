<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klant</title>
    @vite(['resources/css/app.css'])
</head>
<body>
<x-header></x-header>
<x-main-nav></x-main-nav>
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    @php($company = $company ?? null)

    <h2 class="text-2xl font-semibold">{{ $company ? 'Klant bewerken' : 'Nieuw bedrijf' }}</h2>
    <p class="-mt-4 text-sm text-gray-500">Alle velden zijn verplicht.</p>

    <form method="POST" action="{{ $company ? route('companies.update', $company) : route('companies.store') }}" class="grid gap-4 md:max-w-2xl">
        @csrf
        @if ($company)
            @method('PUT')
        @endif

        @if (session('duplicates'))
            <div class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-800">
                <p class="font-medium">Dit bedrijf bestaat mogelijk al:</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach (session('duplicates') as $duplicate)
                        <li>
                            {{ $duplicate->name }} ({{ $duplicate->address }}, {{ $duplicate->email }}) -
                            <a href="{{ route('companies.edit', $duplicate->id) }}" class="underline">bewerken</a>
                        </li>
                    @endforeach
                </ul>
                <label class="mt-3 flex items-center gap-2 font-medium">
                    <input type="checkbox" name="confirm_duplicate" value="1" class="size-5">
                    Toch toevoegen als nieuw bedrijf
                </label>
            </div>
        @endif

        @foreach (['name' => ['Bedrijfsnaam', 'text'], 'address' => ['Adres', 'text'], 'phone' => ['Telefoon', 'tel'], 'email' => ['E-mail', 'email']] as $field => [$label, $type])
            <div class="grid gap-2">
                <label for="{{ $field }}" class="font-medium">{{ $label }}</label>
                <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $company?->$field) }}" class="h-12 rounded-lg border px-4">
                @error($field)
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <div class="flex gap-2">
            <button type="submit" class="h-12 rounded-lg bg-black px-6 text-white">Opslaan</button>
            <a href="{{ $company ? route('companies.show', $company) : route('companies.index') }}" class="flex h-12 items-center rounded-lg border px-6">Annuleren</a>
        </div>
    </form>
</main>
<x-footer></x-footer>
</body>
</html>
