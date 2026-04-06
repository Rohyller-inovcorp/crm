<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\DealController;
use App\Http\Controllers\EntityController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\CalendarEventController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\PushController;
use App\Http\Controllers\DealProposalController;
use App\Http\Controllers\DealTimelineController;
use App\Http\Controllers\LeadFormController;
use App\Http\Controllers\PublicLeadFormController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DealNotesController;
use App\Http\Controllers\AiSuggestionController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\TwoFactorChallengeController;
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

    // ── Duplicados ───────────────────────────────────────────────
    Route::get('/people/duplicates', function () {
        $duplicates = app(\App\Services\PersonService::class)->findDuplicates();
        return inertia('People/Duplicates', [
            'groups' => $duplicates
        ]);
    })->name('people.duplicates');
    Route::post('/people/{primary}/merge/{duplicate}', function ($primary, $duplicate) {

        $primaryPerson = \App\Models\Person::findOrFail($primary);
        $duplicatePerson = \App\Models\Person::findOrFail($duplicate);

        // Mover negócios
        \App\Models\Deal::where('person_id', $duplicate)->update([
            'person_id' => $primary
        ]);

        // Mover eventos
        \App\Models\CalendarEvent::where('person_id', $duplicate)->update([
            'person_id' => $primary
        ]);

        // Apagar duplicado
        $duplicatePerson->delete();

        return back()->with('success', 'Registros mesclados com sucesso.');
    });

    // Módulos del CRM
    Route::resource('entities', EntityController::class);
    Route::resource('people', PersonController::class);
    Route::resource('deals', DealController::class);


    // Kanban JSON
    Route::get('/api/deals-kanban', function () {
        return app(\App\Services\DealService::class)->kanban();
    })->middleware('auth');

    // Mover negócio
    Route::put('/api/deals/{deal}/move', function (\App\Models\Deal $deal, \Illuminate\Http\Request $request) {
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
    });
    Route::post('/deals/{deal}/proposal', [DealProposalController::class, 'upload'])
    ->name('deals.proposal.upload');

    // routes api
    Route::get('/api/entities', fn() => \App\Models\Entity::select('id', 'name')->get());
    Route::get('/api/people', fn() => \App\Models\Person::select('id', 'name')->get());
    Route::get('/api/deals', fn() => \App\Models\Deal::select('id', 'title as name')->get());


    // ── Calendário (página Inertia) ──────────────────────────────
    Route::get('/calendar', fn() => Inertia::render('Calendar/Index'))->name('calendar');

    // ── Calendário API (JSON) ────────────────────────────────────
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('calendar-events-range', [CalendarEventController::class, 'range'])
            ->name('calendar-events.range');

        Route::apiResource('calendar-events', CalendarEventController::class);
    });

    // ── Google OAuth ─────────────────────────────────────────────
    Route::get('/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

    Route::post('/push/subscribe', [PushController::class, 'subscribe']);

    Route::post('/deals/{deal}/send-proposal', [DealProposalController::class, 'send'])
        ->name('deals.proposal.send');
    Route::get('/deals/{deal}/proposal/download', [DealProposalController::class, 'download'])
        ->name('deals.proposal.download');
    Route::post('/deals/{deal}/follow-up/cancel', [\App\Http\Controllers\DealFollowUpController::class, 'cancel'])
        ->name('deals.followup.cancel');
    Route::post('/deals/{deal}/follow-up/responded', [\App\Http\Controllers\DealFollowUpController::class, 'responded'])
        ->name('deals.followup.responded');

    Route::resource('products', \App\Http\Controllers\ProductController::class);
    Route::get('/product-stats', [\App\Http\Controllers\ProductStatsController::class, 'index'])
        ->name('product-stats.index');
    Route::get('/product-stats/export', [\App\Http\Controllers\ProductStatsController::class, 'export'])
        ->name('product-stats.export');

    Route::post('/deals/{deal}/products', [\App\Http\Controllers\DealProductController::class, 'store'])
        ->name('deals.products.store');
    Route::delete('/deals/{deal}/products/{dealProduct}', [\App\Http\Controllers\DealProductController::class, 'destroy'])
        ->name('deals.products.destroy');

    Route::resource('automations', \App\Http\Controllers\AutomationRuleController::class);
    Route::resource('lead-forms', LeadFormController::class);
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/api/chat/sessions', [ChatController::class, 'sessions']);
    Route::post('/api/chat/sessions', [ChatController::class, 'createSession']);
    Route::get('/api/chat/sessions/{session}', [ChatController::class, 'showSession']);
    Route::post('/api/chat/sessions/{session}/messages', [ChatController::class, 'sendMessage']);
    Route::post('/api/chat/sessions/{session}/messages/stream', [ChatController::class, 'sendMessageStream']);
    Route::post('/api/ai-suggestions/{suggestion}/action', [AiSuggestionController::class, 'action']);
    Route::post('/user/two-factor/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::post('/user/two-factor/confirm', [TwoFactorController::class, 'confirm'])->name('2fa.confirm');
    Route::post('/user/two-factor/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');
    Route::post('/deals/{deal}/notes', [DealNotesController::class, 'store'])
        ->name('deals.notes.store');

    Route::get('/activity/{type}/{id}', [\App\Http\Controllers\ActivityLogController::class, 'index'])
        ->name('activity.index');
    Route::get('/deals/{deal}/timeline', [DealTimelineController::class, 'index'])
        ->name('deals.timeline');

});

Route::get('/two-factor/challenge', [TwoFactorChallengeController::class, 'show'])->name('2fa.challenge');
Route::post('/two-factor/challenge', [TwoFactorChallengeController::class, 'verify'])->name('2fa.verify');

Route::get('/public/lead-forms/{token}', [PublicLeadFormController::class, 'show'])
    ->name('public.lead-forms.show');
Route::post('/public/lead-forms/{token}/submit', [PublicLeadFormController::class, 'submit'])
    ->name('public.lead-forms.submit');
Route::get('/public/lead-forms/{token}.js', [PublicLeadFormController::class, 'embed'])
    ->name('public.lead-forms.embed');

require __DIR__ . '/auth.php';
