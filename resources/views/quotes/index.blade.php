<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offertes</title>
    @vite(['resources/css/app.css'])
</head>
<body>
<x-header></x-header>
<x-main-nav></x-main-nav>
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-semibold">Offertes</h2>
            <p class="text-sm text-gray-500">Goedgekeurde offertes zijn zichtbaar voor Finance.</p>
        </div>
        <a href="{{ route('quotes.create') }}" class="rounded-lg bg-black px-5 py-3 text-white">Nieuwe offerte</a>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-green-100 p-3 text-green-800">{{ session('status') }}</p>
    @endif

    <div class="flex flex-wrap gap-2">
        @foreach ([null => 'Alle', 'draft' => 'Wacht op goedkeuring', 'approved' => 'Goedgekeurd'] as $value => $label)
            <a href="{{ route('quotes.index', $value ? ['status' => $value] : []) }}"
               class="flex h-12 items-center rounded-lg border px-5 {{ $status == $value ? 'bg-black text-white' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="overflow-x-auto rounded-xl border">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Nr.</th>
                    <th class="px-4 py-3 font-medium">Bedrijf</th>
                    <th class="hidden px-4 py-3 font-medium md:table-cell">Machine</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($quotes as $quote)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-0">
                            <a href="{{ route('quotes.show', $quote) }}" class="block px-4 py-4 font-medium">{{ $quote->id }}</a>
                        </td>
                        <td class="px-4 py-4">
                            @if ($quote->company)
                                <a href="{{ route('companies.show', $quote->company) }}" class="underline">{{ $quote->company->name }}</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="hidden px-4 py-4 md:table-cell">{{ $quote->quantity }}x {{ $quote->product?->name ?? '(product ontbreekt)' }}</td>
                        <td class="px-4 py-4">{{ $quote->statusLabel() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">Geen offertes gevonden.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-end gap-2 text-sm">
        @if ($quotes->previousPageUrl())
            <a href="{{ $quotes->previousPageUrl() }}" class="flex h-12 items-center rounded-lg border px-5">Vorige</a>
        @endif
        @if ($quotes->nextPageUrl())
            <a href="{{ $quotes->nextPageUrl() }}" class="flex h-12 items-center rounded-lg border px-5">Volgende</a>
        @endif
    </div>
</main>
<x-footer></x-footer>
</body>
</html>
