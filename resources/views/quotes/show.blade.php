<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offerte</title>
    @vite(['resources/css/app.css'])
</head>
<body>
<x-header></x-header>
<x-main-nav></x-main-nav>
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-semibold">Offerte {{ $quote->id }}</h2>
            <p class="text-sm text-gray-500"><a href="{{ route('companies.show', $quote->company) }}" class="underline">{{ $quote->company->name }}</a> - gemaakt door {{ $quote->user->name }}</p>
        </div>
        <span class="rounded-full border px-4 py-2 text-sm font-medium">{{ $quote->statusLabel() }}</span>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-green-100 p-3 text-green-800">{{ session('status') }}</p>
    @endif

    <dl class="grid gap-6 rounded-xl border p-6 sm:grid-cols-2">
        <div>
            <dt class="text-sm text-gray-500">Koffiemachines</dt>
            <dd class="font-medium">{{ $quote->quantity }}x {{ $quote->product->name }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Prijs per maand (excl. btw)</dt>
            <dd class="font-medium">€ {{ number_format($quote->quantity * $quote->product->price, 2, ',', '.') }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Koffiebonen</dt>
            <dd class="font-medium">
                @if ($quote->beanProduct)
                    {{ $quote->beanProduct->name }} (€ {{ number_format($quote->beanProduct->price, 2, ',', '.') }} per kg)
                @else
                    -
                @endif
            </dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Onderhoudscontract</dt>
            <dd class="font-medium">{{ $quote->maintenance_contract ? 'Ja, '.$quote->maintenance_visits_per_year.' keer per jaar' : 'Nee' }}</dd>
        </div>
    </dl>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('quotes.index') }}" class="flex h-12 items-center rounded-lg border px-5">Terug</a>
        @if ($quote->status === 'draft')
            @foreach (['approved' => ['Goedkeuren', 'bg-black text-white'], 'rejected' => ['Afwijzen', 'border text-red-700']] as $value => [$label, $classes])
                <form method="POST" action="{{ route('quotes.update', $quote) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $value }}">
                    <button type="submit" class="h-12 rounded-lg px-5 {{ $classes }}">{{ $label }}</button>
                </form>
            @endforeach
        @endif
    </div>
</main>
<x-footer></x-footer>
</body>
</html>
