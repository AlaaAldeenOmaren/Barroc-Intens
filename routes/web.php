<?php

use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\Salescontroller;
use App\Http\Controllers\TicketNoteController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return redirect(app(AuthController::class)->dashboardRouteFor(auth()->user()));
})->name('home');

// Authentication routes (Blade)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
}); // <-- add this

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect(app(AuthController::class)->dashboardRouteFor(auth()->user()));
    })->name('dashboard');

    // Inkoop route
    Route::get('/inkoop', function () {
        return view('inkoop.inkoophome');
    })->name('inkoophome');

    Route::resource('/maintenance', MaintenanceController::class);

    // Breakdowns: Sales and customer service report/edit them, maintenance may only view
    Route::middleware('role:Sales,Klantenservice')->group(function () {
        Route::resource('/sales', SalesController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::post('/sales/{ticket}/notes', [TicketNoteController::class, 'store'])
            ->whereNumber('ticket')->name('sales.notes.store');
        Route::get('/support', fn () => redirect()->route('sales.index'))->name('support.dashboard');
    });
    Route::middleware('role:Sales,Klantenservice,Hoofd Maintenance,Onderhoudsmedewerker')->group(function () {
        Route::resource('/sales', SalesController::class)->only(['index', 'show']);
    });

    // Customers and quotes: Sales (Finance may only view quotes)
    Route::middleware('role:Sales')->group(function () {
        Route::resource('companies', CompanyController::class)->except(['destroy']);
        Route::get('/company', [CompanyController::class, 'index'])->name('company.index');
        Route::resource('quotes', QuoteController::class)->only(['create', 'store', 'update']);
    });
    Route::middleware('role:Sales,Finance')->group(function () {
        Route::resource('quotes', QuoteController::class)->only(['index', 'show']);
    });

    // Admin routes
    Route::middleware('role:Admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

        Route::resource('users', AdminUserController::class);
        Route::resource('companies', AdminCompanyController::class);
    });

    // Finance route
    Route::middleware('role:Admin,Finance')->group(function () {
        Route::view('/finance', 'Finance.home')->name('Finance.home');
    });
});

require __DIR__ . '/settings.php';
