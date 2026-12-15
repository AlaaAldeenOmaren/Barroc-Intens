<x-layouts.app>
<x-main-nav />
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h2 class="text-2xl font-semibold">Klanten</h2>
        <a href="{{ route('companies.create') }}" class="rounded-lg bg-black px-5 py-3 text-white">Nieuw bedrijf</a>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-green-100 p-3 text-green-800">{{ session('status') }}</p>
    @endif

    @include('companies._table')
</main>
</x-layouts.app>
