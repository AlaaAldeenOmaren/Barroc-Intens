<?php

use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\Salescontroller;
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
    Route::resource('companies', CompanyController::class)->except(['destroy']);
    Route::resource('quotes', QuoteController::class)->only(['index', 'create', 'store', 'show', 'update']);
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

    Route::resource('/sales', SalesController::class);
    Route::resource('/maintenance', MaintenanceController::class);

    // Company & Quote
    Route::resource('companies', CompanyController::class)->except(['destroy']);
    Route::get('/company', [CompanyController::class, 'index'])->name('company.index');
    Route::resource('quotes', QuoteController::class)->only(['index', 'create', 'store', 'show', 'update']);

    // Admin routes
    Route::middleware('role:Admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

        Route::resource('users', AdminUserController::class);
        Route::resource('companies', AdminCompanyController::class);
    });

    // Finance route
    Route::middleware('role:Admin,Finance')->group(function () {
        Route::view('/finance', 'Finance.home')->name('finance.home');
    });
});

require __DIR__ . '/settings.php';
