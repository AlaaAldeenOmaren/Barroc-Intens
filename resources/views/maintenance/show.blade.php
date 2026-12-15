<x-layouts.app>
    <main class="p-6 h-screen">
        <h1 class="text-xl font-semibold">Ticket</h1>

        <p>Type: {{ $tickets->type }}</p>
        <p>Priority: {{ $tickets->priority }}</p>
        <p>Status: {{ $tickets->status }}</p>
        <p>Scheduled: {{ $tickets->scheduled_at }}</p>
        <p>Description: {{ $tickets->description }}</p>

        <h2 class="mt-6 text-lg font-semibold">Notities</h2>
        <div class="mt-2 grid gap-3 max-w-2xl">
            <x-ticket-notes :ticket="$tickets" />
        </div>
    </main>
</x-layouts.app>
