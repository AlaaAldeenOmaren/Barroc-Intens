<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Http\Requests\TicketUpdateRequest;
use App\Models\Company;
use App\Models\Product;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Salescontroller extends Controller
{
    /**
     * Display a listing of the resource (search, status filter, high priority first).
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $user = $request->user();

        $tickets = Ticket::with(['company', 'workOrders.user'])
            // a technician only sees the tickets he or she works on
            ->when($user->role?->name === 'Onderhoudsmedewerker', function ($query) use ($user) {
                $query->whereHas('workOrders', fn ($workOrder) => $workOrder->where('user_id', $user->id));
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('company', fn ($company) => $company->where('name', 'like', "%{$search}%"));
            })
            ->when(in_array($status, ['new', 'scheduled', 'completed'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByRaw("FIELD(priority, 'high', 'normal', 'low')")
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('sales.index', compact('tickets', 'search', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $companies = Company::orderBy('name')->get(['id', 'name']);
        $machines = Product::where('type', 'machine')->orderBy('name')->get(['id', 'name']);
        $companyId = $request->query('company_id');

        return view('sales.create', compact('companies', 'machines', 'companyId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TicketRequest $request): RedirectResponse
    {
        $ticket = Ticket::create([
            ...$request->validated(),
            'type' => 'breakdown',
            'status' => 'new',
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('sales.show', $ticket)->with('status', 'Storing aangemeld.');
    }

    /**
     * Display the specified resource (details and notes).
     */
    public function show(Request $request, string $id): View
    {
        $ticket = Ticket::with(['company', 'user', 'product', 'workOrders.user'])->findOrFail($id);

        if ($request->user()->role?->name === 'Onderhoudsmedewerker') {
            abort_unless($ticket->workOrders->contains('user_id', $request->user()->id), 403);
        }

        return view('sales.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $ticket = Ticket::with('company')->findOrFail($id);
        $machines = Product::where('type', 'machine')->orderBy('name')->get(['id', 'name']);

        return view('sales.edit', compact('ticket', 'machines'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TicketUpdateRequest $request, string $id): RedirectResponse
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update($request->validated());

        return redirect()->route('sales.show', $ticket)->with('status', 'Wijzigingen opgeslagen.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Ticket::destroy($id);
        return redirect()->route('sales.index');
    }
}
