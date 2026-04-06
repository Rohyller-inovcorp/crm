<?php

namespace App\Http\Controllers;

use App\Models\AiSuggestion;
use App\Models\AiSuggestionEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiSuggestionController extends Controller
{
    public function action(Request $request, AiSuggestion $suggestion)
    {
        if ($suggestion->tenant_id !== Auth::user()->tenant_id || $suggestion->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'action' => 'required|string|in:accept,snooze,archive',
        ]);

        $status = match ($data['action']) {
            'accept' => 'accepted',
            'snooze' => 'snoozed',
            'archive' => 'archived',
            default => $suggestion->status,
        };

        $suggestion->status = $status;
        $suggestion->save();

        AiSuggestionEvent::create([
            'ai_suggestion_id' => $suggestion->id,
            'user_id' => Auth::id(),
            'action' => $data['action'],
        ]);

        return response()->json(['success' => true]);
    }
}
