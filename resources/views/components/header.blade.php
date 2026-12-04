 @vite(['resources/css/app.css', 'resources/js/app.js'])
<header class="bg-black rounded-b-2xl text-white">
    <nav class="flex flex-row justify-between items-center px-6  py-8">
        <h1 class="ml-3 text-3xl">B</h1>
        <div class=" flex flex-row items-center">
        <img class="rounded-full mr-7" src="https://placehold.co/40x40" alt="">
        <a class="mr-2" href="/login">login</a>
        </div>
    </nav>
</header>
{{ $slot }}
