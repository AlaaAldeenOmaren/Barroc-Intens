<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketNoteRequest;
use App\Models\Note;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;

class TicketNoteController extends Controller
{
    public function store(TicketNoteRequest $request, Ticket $ticket): RedirectResponse
    {
        Note::create([
            'company_id' => $ticket->company_id,
            'user_id' => $request->user()->id,
            'ticket_id' => $ticket->id,
            'type' => 'ticket',
            'note' => $request->validated('note'),
        ]);

        return redirect()->route('sales.show', $ticket)->with('status', 'Notitie toegevoegd.');
    }
}
