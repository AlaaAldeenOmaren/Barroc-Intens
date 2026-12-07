<x-layouts.app>
    <main class="h-screen">
            <div class="max-w-6xl mx-auto px-6 py-8 space-y-6">
        <div class="flex flex-wrap items-center gap-4 border-b border-gray-200 pb-3 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="font-medium underline">Dashboard</a>
            <a href="{{ route('admin.users.index') }}" class="font-medium hover:underline">Medewerkers</a>
            <a href="{{ route('admin.companies.index') }}" class="font-medium hover:underline">Klanten</a>
        </div>

        <h1>Admin Dashboard</h1>
        <p>Welkom, {{ auth()->user()->name }}.</p>
        <p><em>Dashboard overzicht komt later.</em></p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded text-sm">Uitloggen</button>
        </form>
    </main>
</x-layouts.app>
