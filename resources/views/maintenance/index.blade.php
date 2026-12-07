<x-layouts.app>
    <main class="p-6 min-h-screen">
        <h1 class="text-xl font-semibold">Tickets</h1>

        @foreach ($tickets as $ticket)
            <div class="mt-4">
                <a href="{{ route('maintenance.show', $ticket->id) }}" class="text-blue-600 underline hover:text-blue-800">
                    {{ $ticket->type }}
                </a>
                <p>{{ $ticket->status }}</p>
                <p>{{ $ticket->description }}</p>
            </div>
        @endforeach
    </main>
</x-layouts.app>
