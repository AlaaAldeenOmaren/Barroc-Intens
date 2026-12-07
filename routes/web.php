<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\Salescontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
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
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('role:Admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
    });
    // Inkoop route
    Route::get('/inkoop', function () {
        return view('inkoop.inkoophome');
    })->name('inkoophome');

      Route::resource('/sales', SalesController::class);
      Route::resource('/maintenance', MaintenanceController::class);

});

require __DIR__ . '/settings.php';
