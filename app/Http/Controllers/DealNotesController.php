<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DealNotesController extends Controller
{
    public function store(Request $request, Deal $deal)
    {
        if ($deal->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $data = $request->validate([
            'note' => 'required|string|max:2000',
        ]);

        $stamp = now()->format('Y-m-d H:i');
        $header = "\n\n[{$stamp}] " . Auth::user()->name . ":\n";
        $deal->notes = trim(($deal->notes ?? '') . $header . $data['note']);
        $deal->save();

        app(\App\Services\ActivityLogService::class)->record(
            $deal,
            'note_updated',
            'Nota adicionada',
            ['notes' => $data['note']]
        );

        app(\App\Services\AiSuggestionService::class)->generateForDeal(
            $deal,
            Auth::user(),
            'note_added'
        );

        return response()->json(['success' => true]);
    }
}
