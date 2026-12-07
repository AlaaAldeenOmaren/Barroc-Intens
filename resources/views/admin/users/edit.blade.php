<x-layouts.app>
    <div class="max-w-2xl mx-auto px-6 py-8 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Medewerker bewerken</h1>
            <a href="{{ route('admin.users.index') }}" class="text-sm underline">Terug</a>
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

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="border border-gray-200 rounded p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Naam</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label for="role_id" class="block text-sm font-medium mb-1">Rol</label>
                <select id="role_id" name="role_id" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id) == $role->id)>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Nieuw wachtwoord (optioneel)</label>
                <input id="password" type="password" name="password"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1">Bevestig nieuw wachtwoord</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded text-sm">
                    Bijwerken
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-300 rounded text-sm">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
