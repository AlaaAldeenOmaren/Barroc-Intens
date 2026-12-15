<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuoteRequest;
use App\Models\Company;
use App\Models\Product;
use App\Models\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function index(Request $request): View
    {
        // Finance only sees approved quotes
        $status = $request->user()->role?->name === 'Finance' ? 'approved' : $request->query('status');

        $quotes = Quote::query()
            ->with(['company', 'product'])
            ->when(in_array($status, ['draft', 'approved', 'rejected'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('quotes.index', compact('quotes', 'status'));
    }

    public function create(Request $request): View
    {
        return view('quotes.create', [
            'companies' => Company::orderBy('name')->get(['id', 'name']),
            'machines' => Product::where('type', 'machine')->orderBy('price')->get(),
            'beans' => Product::where('type', 'bean')->orderBy('name')->get(),
            'companyId' => $request->integer('company_id'),
        ]);
    }

    public function store(QuoteRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $quote = Quote::create([
            ...$data,
            'user_id' => $request->user()->id,
            'maintenance_contract' => $request->boolean('maintenance_contract'),
            'maintenance_visits_per_year' => $request->boolean('maintenance_contract') ? $data['maintenance_visits_per_year'] : null,
            'status' => 'draft',
        ]);

        return to_route('quotes.show', $quote)->with('status', 'Offerte aangemaakt.');
    }

    public function show(Request $request, Quote $quote): View
    {
        abort_if($request->user()->role?->name === 'Finance' && $quote->status !== 'approved', 403);

        $quote->load(['company', 'user', 'product', 'beanProduct']);

        return view('quotes.show', compact('quote'));
    }

    public function update(Request $request, Quote $quote): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        if ($quote->status === 'draft') {
            $quote->update($data);
        }

        return to_route('quotes.show', $quote)->with('status', 'Offerte bijgewerkt.');
    }
}
