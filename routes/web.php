<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
      Route::get('/inkoop', function () {
        return view('inkoop.inkoophome');
    })->name('inkoophome');
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::resource('companies', CompanyController::class)->except(['destroy']);
    Route::resource('quotes', QuoteController::class)->only(['index', 'create', 'store', 'show', 'update']);
});


require __DIR__.'/settings.php';
