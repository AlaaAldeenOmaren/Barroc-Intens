<x-layouts.app>
    <main class="p-6 min-h-screen">
        <h1 class="text-xl font-semibold">Tickets</h1>

        <a href="{{ route('sales.create') }}" class="inline-block mt-4 border border-blue-600 text-blue-600 rounded px-3 py-1 hover:bg-blue-50">
            Create ticket
        </a>

        @foreach ($tickets as $ticket)
            <div class="mt-4 flex gap-4">
                <span>{{ $ticket->type }}</span>
                <a href="{{ route('sales.edit', $ticket->id) }}" class="text-blue-600 underline hover:text-blue-800">
                    Edit
                </a>
            </div>
        @endforeach
    </main>
</x-layouts.app>
