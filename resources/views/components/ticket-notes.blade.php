@props(['ticket'])

@php
    // newest note first
    $notes = $ticket->notes()->with('user')->orderByDesc('created_at')->orderByDesc('id')->get();
@endphp

@forelse ($notes as $note)
    <article class="rounded-xl border p-4">
        <p class="text-sm text-gray-500">
            {{ $note->created_at?->timezone('Europe/Amsterdam')->format('d-m-Y H:i') }} - {{ $note->user?->name ?? 'Onbekend' }}
        </p>
        <p class="mt-1 whitespace-pre-line">{{ $note->note }}</p>
    </article>
@empty
    <p class="text-gray-500">Nog geen notities.</p>
@endforelse
