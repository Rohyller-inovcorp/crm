<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\DealController;
use App\Http\Controllers\EntityController;
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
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

    
    Route::get('/people', function () {
        return Inertia::render('People/Index', [
            'people' => \App\Models\Person::with('entity')->orderBy('name')->get()
        ]);
    });
    Route::get('/people/create', function () {
        return Inertia::render('People/Create', [
            'entities' => \App\Models\Entity::orderBy('name')->get()
        ]);
    });
    Route::get('/people/{person}/edit', function (\App\Models\Person $person) {
        return Inertia::render('People/Edit', [
            'person' => $person->load('entity'),
            'entities' => \App\Models\Entity::orderBy('name')->get()
        ]);
    });
    
    Route::get('/deals', fn() => Inertia::render('Deals/Index'));
    Route::post('/deals/{deal}/proposal', [DealController::class, 'uploadProposal']);
    Route::post('/deals/{deal}/send-proposal', [DealController::class, 'sendProposal']);
    Route::get('/calendar', fn() => Inertia::render('Calendar/Index'));
});

require __DIR__.'/auth.php';
