<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klanten</title>
    @vite(['resources/css/app.css'])
</head>
<body>
<x-header></x-header>
<x-main-nav></x-main-nav>
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h2 class="text-2xl font-semibold">Klanten</h2>
        <a href="{{ route('companies.create') }}" class="rounded-lg bg-black px-5 py-3 text-white">Nieuw bedrijf</a>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-green-100 p-3 text-green-800">{{ session('status') }}</p>
    @endif

    <form method="GET" action="{{ route('companies.index') }}" class="flex gap-2">
        <input type="search" name="search" value="{{ $search }}" placeholder="Bedrijfsnaam" class="h-12 w-full rounded-lg border px-4">
        <button type="submit" class="h-12 rounded-lg bg-black px-5 text-white">Zoeken</button>
        @if ($search !== '')
            <a href="{{ route('companies.index') }}" class="flex h-12 items-center rounded-lg border px-5">Wissen</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Bedrijf</th>
                    <th class="px-4 py-3 font-medium">Adres</th>
                    <th class="hidden px-4 py-3 font-medium md:table-cell">Telefoon</th>
                    <th class="hidden px-4 py-3 font-medium lg:table-cell">E-mail</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($companies as $company)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-0">
                            <a href="{{ route('companies.show', $company) }}" class="block px-4 py-4 font-medium">{{ $company->name }}</a>
                        </td>
                        <td class="px-4 py-4">{{ $company->address }}</td>
                        <td class="hidden px-4 py-4 md:table-cell">{{ $company->phone }}</td>
                        <td class="hidden px-4 py-4 lg:table-cell">{{ $company->email }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">Geen bedrijven gevonden.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between text-sm">
        <span class="text-gray-500">{{ $companies->total() }} bedrijven</span>
        <div class="flex gap-2">
            @if ($companies->previousPageUrl())
                <a href="{{ $companies->previousPageUrl() }}" class="flex h-12 items-center rounded-lg border px-5">Vorige</a>
            @endif
            @if ($companies->nextPageUrl())
                <a href="{{ $companies->nextPageUrl() }}" class="flex h-12 items-center rounded-lg border px-5">Volgende</a>
            @endif
        </div>
    </div>
</main>
<x-footer></x-footer>
</body>
</html>
