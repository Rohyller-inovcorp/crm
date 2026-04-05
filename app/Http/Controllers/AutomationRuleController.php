<?php

namespace App\Http\Controllers;

use App\Models\AutomationRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutomationRuleController extends Controller
{
    public function index()
    {
        $rules = AutomationRule::orderByDesc('created_at')->get();

        return inertia('Automations/Index', [
            'rules' => $rules,
            'stages' => ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'],
            'users' => \App\Models\User::select('id', 'name')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create()
    {
        return inertia('Automations/Create', [
            'stages' => ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'],
            'users' => \App\Models\User::select('id', 'name')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'days_inactive' => 'required|integer|min:0',
            'stages' => 'nullable',
            'owners' => 'nullable',
            'create_calendar_event' => 'boolean',
            'notify_internal' => 'boolean',
            'event_title_template' => 'nullable|string|max:255',
        ]);

        $validated['stages'] = $this->normalizeArray($validated['stages'] ?? null);
        $validated['owners'] = $this->normalizeArray($validated['owners'] ?? null);

        AutomationRule::create([
            ...$validated,
            'tenant_id' => Auth::user()->tenant_id,
            'active' => true,
        ]);

        return redirect()->route('automations.index');
    }

    public function edit(AutomationRule $automation)
    {
        return inertia('Automations/Edit', [
            'rule' => $automation,
            'stages' => ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'],
            'users' => \App\Models\User::select('id', 'name')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request, AutomationRule $automation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'days_inactive' => 'required|integer|min:0',
            'stages' => 'nullable',
            'owners' => 'nullable',
            'create_calendar_event' => 'boolean',
            'notify_internal' => 'boolean',
            'event_title_template' => 'nullable|string|max:255',
            'active' => 'boolean',
        ]);

        $validated['stages'] = $this->normalizeArray($validated['stages'] ?? null);
        $validated['owners'] = $this->normalizeArray($validated['owners'] ?? null);

        $automation->update($validated);

        return redirect()->route('automations.index');
    }

    private function normalizeArray($value): ?array
    {
        if (is_array($value)) {
            return $value;
        }
        if ($value === null || $value === '' || $value === 'all') {
            return null;
        }
        return [$value];
    }

    public function destroy(AutomationRule $automation)
    {
        $automation->delete();
        return response()->noContent();
    }
}
