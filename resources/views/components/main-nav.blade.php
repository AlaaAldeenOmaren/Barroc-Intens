@php($role = auth()->user()?->role?->name)
<nav class="mx-auto flex max-w-5xl gap-2 px-6 pt-6">
    @if (in_array($role, ['Admin', 'Sales'], true))
        <a href="{{ route('companies.index') }}"
           class="flex h-12 items-center rounded-lg px-5 {{ request()->routeIs('companies.*') ? 'bg-black text-white' : 'border' }}">Klanten</a>
    @endif
    @if (in_array($role, ['Admin', 'Sales', 'Finance'], true))
        <a href="{{ route('quotes.index') }}"
           class="flex h-12 items-center rounded-lg px-5 {{ request()->routeIs('quotes.*') ? 'bg-black text-white' : 'border' }}">Offertes</a>
    @endif
    @if (in_array($role, ['Admin', 'Sales', 'Klantenservice', 'Hoofd Maintenance', 'Onderhoudsmedewerker'], true))
        <a href="{{ route('sales.index') }}"
           class="flex h-12 items-center rounded-lg px-5 {{ request()->routeIs('sales.*') ? 'bg-black text-white' : 'border' }}">Storingen</a>
    @endif
</nav>
