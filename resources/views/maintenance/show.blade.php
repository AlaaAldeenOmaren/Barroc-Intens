<x-layouts.app>
    <main class="p-6 h-screen">
        <h1 class="text-xl font-semibold">Ticket</h1>

        <p>Type: {{ $tickets->type }}</p>
        <p>Priority: {{ $tickets->priority }}</p>
        <p>Status: {{ $tickets->status }}</p>
        <p>Scheduled: {{ $tickets->scheduled_at }}</p>
        <p>Description: {{ $tickets->description }}</p>
    </main>
</x-layouts.app>
