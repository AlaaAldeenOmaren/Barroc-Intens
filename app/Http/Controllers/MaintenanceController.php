<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
      /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::all();
        return view('maintenance.index')->with('tickets', $tickets);
    }
     public function show(string $id)
    {
        $tickets = ticket::findOrFail($id);
        return view('maintenance.show', compact('tickets'));
    }

}
