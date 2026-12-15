<x-layouts.app>
    <div class="max-w-6xl mx-auto px-6 py-8 space-y-6">
        <div class="flex flex-wrap items-center gap-4 border-b border-gray-200 pb-3 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="font-medium hover:underline">Dashboard</a>
            <a href="{{ route('admin.users.index') }}" class="font-medium hover:underline">Medewerkers</a>
            <a href="{{ route('admin.companies.index') }}" class="font-medium underline">Klanten</a>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-2xl font-semibold">Klanten</h2>
            <a href="{{ route('companies.create') }}" class="rounded-lg bg-black px-5 py-3 text-white">Nieuw bedrijf</a>
        </div>

        @if (session('status'))
            <p class="rounded-lg bg-green-100 p-3 text-green-800">{{ session('status') }}</p>
        @endif

        @include('companies._table')
    </div>
</x-layouts.app>
