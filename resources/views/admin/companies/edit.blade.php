<x-layouts.app>
    <div class="max-w-2xl mx-auto px-6 py-8 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Klant bewerken</h1>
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

        <form method="POST" action="{{ route('admin.companies.update', $company) }}" class="border border-gray-200 rounded p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Bedrijfsnaam</label>
                <input id="name" type="text" name="name" value="{{ old('name', $company->name) }}" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email', $company->email) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium mb-1">Telefoon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $company->phone) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label for="address" class="block text-sm font-medium mb-1">Adres</label>
                <input id="address" type="text" name="address" value="{{ old('address', $company->address) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded text-sm">
                    Bijwerken
                </button>
                <a href="{{ route('admin.companies.index') }}" class="px-4 py-2 border border-gray-300 rounded text-sm">
                    Annuleren
                </a>
            </div>
        </form>
    </div>

</x-layouts.app>
