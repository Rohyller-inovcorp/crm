<?php

use App\Http\Controllers\EntityController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\CalendarEventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityLogController;

Route::put('/deals/{deal}/move', function (\App\Models\Deal $deal, \Illuminate\Http\Request $request) {
    $oldStage = $deal->stage;
    $newStage = $request->input('stage');

    $deal->update([
        'stage' => $newStage,
        'probability' => match ($newStage) {
            'lead'        => 10,
            'proposta'    => 40,
            'negociacao'  => 70,
            'follow_up'   => 50,
            'ganho'       => 100,
            'perdido'     => 0,
            default       => 0,
        }
    ]);

    // Registrar log
    app(\App\Services\ActivityLogService::class)->record(
        $deal,
        'stage_changed',
        "Mudou de {$oldStage} para {$newStage}",
        ['from' => $oldStage, 'to' => $newStage]
    );

    if ($oldStage !== $newStage) {
        if ($newStage === 'follow_up') {
            app(\App\Services\DealFollowUpService::class)->start($deal, \Illuminate\Support\Facades\Auth::user());
        } else {
            app(\App\Services\DealFollowUpService::class)->stop($deal, 'stage_changed', \Illuminate\Support\Facades\Auth::user());
        }
    }

    return response()->json(['success' => true]);
})->middleware('auth');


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

