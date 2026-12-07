<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Finance') | Barroc Intens</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/finance.css') }}">
</head>
<body>
    <x-header></x-header>

    <main class="finance-app min-h-screen">
        @include('Finance.partials.nav')

        @if (session('finance_message'))
            <p role="status">{{ session('finance_message') }}</p>
        @endif

        @if ($errors->any())
            <ul role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @yield('finance-content')
    </main>

    <x-footer></x-footer>
</body>
</html>
