<nav class="mx-auto flex max-w-5xl gap-2 px-6 pt-6">
    <a href="{{ route('companies.index') }}"
       class="flex h-12 items-center rounded-lg px-5 {{ request()->routeIs('companies.*') ? 'bg-black text-white' : 'border' }}">Klanten</a>
    <a href="{{ route('quotes.index') }}"
       class="flex h-12 items-center rounded-lg px-5 {{ request()->routeIs('quotes.*') ? 'bg-black text-white' : 'border' }}">Offertes</a>
</nav>
