<x-layouts.app>
<x-main-nav />
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h2 class="text-2xl font-semibold">{{ $company->name }}</h2>
        <div class="flex gap-2">
            <a href="{{ route('companies.index') }}" class="flex h-12 items-center rounded-lg border px-5">Terug</a>
            <a href="{{ route('quotes.create', ['company_id' => $company->id]) }}" class="flex h-12 items-center rounded-lg border px-5">Offerte maken</a>
            @if (in_array(auth()->user()?->role?->name, ['Admin', 'Sales', 'Klantenservice'], true))
                <a href="{{ route('sales.create', ['company_id' => $company->id]) }}" class="flex h-12 items-center rounded-lg border px-5">Storing melden</a>
            @endif
            <a href="{{ route('companies.edit', $company) }}" class="flex h-12 items-center rounded-lg bg-black px-5 text-white">Bewerken</a>
        </div>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-green-100 p-3 text-green-800">{{ session('status') }}</p>
    @endif

    <dl class="grid gap-6 rounded-xl border p-6 sm:grid-cols-2">
        <div>
            <dt class="text-sm text-gray-500">Adres</dt>
            <dd class="font-medium">{{ $company->address }}</dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">Telefoon</dt>
            <dd class="font-medium"><a href="tel:{{ $company->phone }}">{{ $company->phone }}</a></dd>
        </div>
        <div>
            <dt class="text-sm text-gray-500">E-mail</dt>
            <dd class="font-medium"><a href="mailto:{{ $company->email }}">{{ $company->email }}</a></dd>
        </div>
    </dl>
</main>
</x-layouts.app>
