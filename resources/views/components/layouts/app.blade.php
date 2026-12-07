<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
    @vite(['resources/css/app.css'])
</head>
<body>
    <header class="bg-black rounded-b-2xl text-white">
        <nav class="flex flex-row justify-between items-center px-6  py-8">
            <h1 class="ml-3 text-3xl">B</h1>
            <div class=" flex flex-row items-center">
                <img class="rounded-full mr-7" src="https://placehold.co/40x40" alt="">

                @guest
                    <a class="mr-2" href="{{ route('login') }}">login</a>
                @endguest

                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="mr-2" type="submit">Logout</button>
                    </form>
                @endauth
            </div>
        </nav>
    </header>
    {{ $slot }}
    <footer class="bg-black h-64  rounded-t-2xl px-6 text-white flex items-center p-4">
        <div class="grid grid-cols-3 items-center w-full">
            <div class="justify-self-start">
                <ul class="ml-2">
                    <li>46 Schorsmolenstraat</li>
                    <li>Breda</li>
                    <li class="mt-3">BarrocBusiness@gmail.com</li>
                </ul>
            </div>
            <div>
                <h1 class=" text-l text-center">barroc-intens, 2026 &copy</h1>
            </div>
            <div>
                <h1 class="mr-2 text-3xl text-right">B</h1>
            </div>
        </div>
    </footer>
</body>

</html>
