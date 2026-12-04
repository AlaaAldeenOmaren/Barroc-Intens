<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barroc Intens</title>

</head>

<body>
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>Role: {{ auth()->user()->role?->name ?? 'No role assigned' }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Log out</button>
    </form>

    @if (auth()->user()->role?->name === 'Admin')
        <p><a href="{{ route('admin.users.create') }}">Create User</a></p>
    @endif
</body>

</html>
