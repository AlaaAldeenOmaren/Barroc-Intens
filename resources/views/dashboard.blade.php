<x-layouts.app>
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>Role: {{ auth()->user()->role?->name ?? 'No role assigned' }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Log out</button>
    </form>

    @if (auth()->user()->role?->name === 'Admin')
        <p><a href="{{ route('admin.users.create') }}">Create User</a></p>
    @endif
</x-layouts.app>
