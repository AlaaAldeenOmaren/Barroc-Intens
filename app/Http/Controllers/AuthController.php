<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'Invalid email or password.',
            ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboardRouteFor(User $user): string
    {
        return match ($user->role?->name) {
            'Admin' => route('admin.dashboard'),
            'Inkoop' => route('inkoophome'),
            'Sales' => route('sales.index'),
            'Finance' => route('finance.dashboard'),
            'Hoofd Maintenance' => route('maintenance.head.dashboard'),
            'Onderhoudsmedewerker' => route('maintenance.worker.dashboard'),
            'Klantenservice' => route('support.dashboard'),
            default => route('companies.index'),
        };
    }
}

