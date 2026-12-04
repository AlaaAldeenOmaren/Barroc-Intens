<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $companies = Company::query()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('companies.index', compact('companies', 'search'));
    }

    public function create(): View
    {
        return view('companies.form');
    }

    public function store(CompanyRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $duplicates = Company::query()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($data['name'])])
            ->orWhereRaw('LOWER(email) = ?', [mb_strtolower($data['email'])])
            ->get(['id', 'name', 'address', 'email']);

        if ($duplicates->isNotEmpty() && ! $request->boolean('confirm_duplicate')) {
            return back()->withInput()->with('duplicates', $duplicates);
        }

        $company = Company::create($data);

        return to_route('companies.show', $company)->with('status', 'Klant toegevoegd.');
    }

    public function show(Company $company): View
    {
        return view('companies.show', compact('company'));
    }

    public function edit(Company $company): View
    {
        return view('companies.form', compact('company'));
    }

    public function update(CompanyRequest $request, Company $company): RedirectResponse
    {
        $company->update($request->validated());

        return to_route('companies.show', $company)->with('status', 'Klantgegevens opgeslagen.');
    }
}
