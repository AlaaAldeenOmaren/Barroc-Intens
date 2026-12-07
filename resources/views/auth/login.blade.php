<x-layouts.app>

    <main class="h-screen">
        <div class="max-w-2xl mx-auto px-6 py-8 space-y-6">
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-semibold">INLOGGEN</h1>
                <a href="{{ route('admin.companies.index') }}" class="text-sm underline">Terug</a>
            </div>


            @if ($errors->any())
                <div class="p-3 bg-red-100 text-red-800 rounded text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}" class="border border-gray-200 rounded p-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                </div>

                <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded text-sm">Log in</button>
            </form>

        </div>
    </main>
</x-layouts.app>
