<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Product;
use App\Models\Ticket;
use Illuminate\Http\Request;

class Salescontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::all();
        return view('sales.index')->with('tickets', $tickets);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sales.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:500',
            'type' => 'required|in:periodic_maintenance,breakdown',
            'priority' => 'required|in:low,normal,high',
            'scheduled_at' => 'required|date|after_or_equal:today',
            'status' => 'required|in:new,scheduled,completed',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['company_id'] = Company::inRandomOrder()->value('id');
        $validated['product_id'] = Product::inRandomOrder()->value('id');

        Ticket::create($validated);

        return redirect()->route('sales.index')->with('success', 'Task created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tickets = ticket::findOrFail($id);
        return view('sales.show', compact('tickets'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tickets = Ticket::findOrFail($id);
        return view('sales.edit', compact('tickets'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:500',
            'type' => 'required|in:periodic_maintenance,breakdown',
            'priority' => 'required|in:low,normal,high',
            'scheduled_at' => 'required|date',
            'status' => 'required|in:new,scheduled,completed',
        ]);
        $tickets = Ticket::findOrFail($id);
        $tickets->update($validated);
        return redirect()->route('sales.index');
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
