<x-layouts.app>
<x-main-nav />
<main class="mx-auto flex max-w-5xl flex-col gap-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-semibold">Storingen</h2>
            <p class="text-sm text-gray-500">Storingen met hoge prioriteit staan bovenaan.</p>
        </div>
        @if (in_array(auth()->user()?->role?->name, ['Admin', 'Sales', 'Klantenservice'], true))
            <a href="{{ route('sales.create') }}" class="rounded-lg bg-black px-5 py-3 text-white">Storing melden</a>
        @endif
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-green-100 p-3 text-green-800">{{ session('status') }}</p>
    @endif

    <form method="GET" action="{{ route('sales.index') }}" class="flex flex-wrap gap-2">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="search" name="search" value="{{ $search }}" placeholder="Zoek op bedrijfsnaam"
               class="h-12 min-w-64 flex-1 rounded-lg border px-4">
        <button type="submit" class="h-12 rounded-lg bg-black px-5 text-white">Zoeken</button>
    </form>

    <div class="flex flex-wrap gap-2">
        @foreach ([null => 'Alle', 'new' => 'Nieuw', 'scheduled' => 'Ingepland', 'completed' => 'Afgehandeld'] as $value => $label)
            <a href="{{ route('sales.index', array_filter(['search' => $search, 'status' => $value])) }}"
               class="flex h-12 items-center rounded-lg border px-5 {{ $status == $value ? 'bg-black text-white' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="overflow-x-auto rounded-xl border">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Bedrijf</th>
                    <th class="hidden px-4 py-3 font-medium md:table-cell">Soort</th>
                    <th class="px-4 py-3 font-medium">Prioriteit</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Ingepland</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-0">
                            <a href="{{ route('sales.show', $ticket) }}" class="block px-4 py-4 font-medium underline">{{ $ticket->company?->name ?? '(bedrijf ontbreekt)' }}</a>
                        </td>
                        <td class="hidden px-4 py-4 md:table-cell">{{ $ticket->typeLabel() }}</td>
                        <td class="px-4 py-4">
                            <span class="rounded-full px-3 py-1 {{ $ticket->priority === 'high' ? 'bg-red-100 text-red-800' : ($ticket->priority === 'normal' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-700') }}">{{ $ticket->priorityLabel() }}</span>
                        </td>
                        <td class="px-4 py-4">{{ $ticket->statusLabel() }}</td>
                        <td class="px-4 py-4">
                            @if ($ticket->status === 'scheduled')
                                {{ $ticket->scheduled_at?->format('d-m-Y H:i') ?? '-' }}<br>
                                <span class="text-gray-500">{{ $ticket->technicianName() ?? 'Nog geen monteur' }}</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Geen storingen gevonden</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-end gap-2 text-sm">
        @if ($tickets->previousPageUrl())
            <a href="{{ $tickets->previousPageUrl() }}" class="flex h-12 items-center rounded-lg border px-5">Vorige</a>
        @endif
        @if ($tickets->nextPageUrl())
            <a href="{{ $tickets->nextPageUrl() }}" class="flex h-12 items-center rounded-lg border px-5">Volgende</a>
        @endif
    </div>
</main>
</x-layouts.app>
