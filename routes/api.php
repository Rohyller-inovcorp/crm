<?php

use App\Http\Controllers\EntityController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\CalendarEventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityLogController;

Route::put('/deals/{deal}/move', function (\App\Models\Deal $deal) {
    $oldStage = $deal->stage;
    $newStage = request('stage');
    $deal->update([
        'stage' => request('stage'),
        'probability' => match (request('stage')) {
            'Lead' => 10,
            'Proposta' => 40,
            'Negociação' => 70,
            'Ganho' => 100,
            'Perdido' => 0,
        }
    ]);
    // Registrar log
    app(\App\Services\ActivityLogService::class)->record(
        $deal,
        'stage_changed',
        "Mudou de {$oldStage} para {$newStage}",
        ['from' => $oldStage, 'to' => $newStage]
    );
    return response()->json(['success' => true]);
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('entities', EntityController::class);
    Route::apiResource('people', PersonController::class);
    Route::apiResource('deals', DealController::class);
    Route::apiResource('calendar-events', CalendarEventController::class);

    Route::get('/deals-kanban', [DealController::class, 'kanban']);
    Route::get('/calendar-events-range', [CalendarEventController::class, 'range']);

    Route::post('/calendar-events', [CalendarEventController::class, 'store']);
    Route::put('/calendar-events/{calendarEvent}', [CalendarEventController::class, 'update']);
    Route::delete('/calendar-events/{calendarEvent}', [CalendarEventController::class, 'destroy']);
    Route::get('/activity/{type}/{id}', [ActivityLogController::class, 'index']);
});

