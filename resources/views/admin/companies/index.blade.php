<x-layouts.app>
    <div class="max-w-6xl mx-auto px-6 py-8 space-y-6">
        <div class="flex flex-wrap items-center gap-4 border-b border-gray-200 pb-3 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="font-medium hover:underline">Dashboard</a>
            <a href="{{ route('admin.users.index') }}" class="font-medium hover:underline">Medewerkers</a>
            <a href="{{ route('admin.companies.index') }}" class="font-medium underline">Klanten</a>
        </div>

        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Klanten ({{ $companies->total() }})</h1>
            <a href="{{ route('admin.companies.create') }}" class="px-4 py-2 bg-gray-900 text-white rounded text-sm">
                + Nieuwe klant
            </a>
        </div>

        @if (session('success'))
            <div class="p-3 bg-green-100 text-green-800 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 bg-red-100 text-red-800 rounded text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="overflow-x-auto border border-gray-200 rounded">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="py-2.5 px-4 font-semibold">Bedrijfsnaam</th>
                        <th class="py-2.5 px-4 font-semibold">E-mail</th>
                        <th class="py-2.5 px-4 font-semibold">Telefoon</th>
                        <th class="py-2.5 px-4 font-semibold">Adres</th>
                        <th class="py-2.5 px-4 font-semibold">Acties</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($companies as $company)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2.5 px-4">{{ $company->name }}</td>
                            <td class="py-2.5 px-4">{{ $company->email ?? '-' }}</td>
                            <td class="py-2.5 px-4">{{ $company->phone ?? '-' }}</td>
                            <td class="py-2.5 px-4">{{ $company->address ?? '-' }}</td>
                            <td class="py-2.5 px-4">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.companies.edit', $company) }}" class="underline text-blue-600">
                                        Bewerken
                                    </a>
                                    <form method="POST" action="{{ route('admin.companies.destroy', $company) }}" onsubmit="return confirm('Weet je het zeker?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="underline text-red-600">
                                            Verwijderen
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $companies->links() }}
        </div>
    </div>
</x-layouts.app>
