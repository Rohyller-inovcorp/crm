<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\DealController;
use App\Http\Controllers\EntityController;
use App\Http\Controllers\PersonController;
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Módulos del CRM
    Route::resource('entities', EntityController::class);
    Route::resource('people', PersonController::class);
    
    Route::get('/deals', fn() => Inertia::render('Deals/Index'));
    Route::post('/deals/{deal}/proposal', [DealController::class, 'uploadProposal']);
    Route::post('/deals/{deal}/send-proposal', [DealController::class, 'sendProposal']);
    Route::get('/calendar', fn() => Inertia::render('Calendar/Index'));
});

require __DIR__.'/auth.php';
