<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Barroc Intens</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <x-header></x-header>

    <main>
        @yield('finance-content')
    </main>

    <x-footer></x-footer>

</body>
</html>
