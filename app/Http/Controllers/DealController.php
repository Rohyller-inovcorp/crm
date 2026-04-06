<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Entity;
use App\Models\Person;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDealRequest;
use App\Http\Requests\UpdateDealRequest;
use App\Http\Resources\DealResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DealController extends Controller
{
    use AuthorizesRequests;
public function index(Request $request)
{
    $filters = $request->only(['owner_id', 'min_value', 'max_value', 'date_from', 'date_to']);

    return inertia('Deals/Index', [
        'deals'   => app(\App\Services\DealService::class)->kanban($filters),
        'stages'  => ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'],
        'users'   => \App\Models\User::select('id', 'name')
                        ->where('tenant_id', Auth::user()->tenant_id)
                        ->orderBy('name')
                        ->get(),
        'filters' => $filters,
    ]);
}

    public function create()
    {
        return inertia('Deals/Create', [
            'entities' => Entity::select('id', 'name')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->get(),

            'people' => Person::select('id', 'name', 'entity_id')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'entity_id' => 'nullable|exists:entities,id',
            'person_id' => 'nullable|exists:people,id',
            'value' => 'nullable|numeric',
            'stage' => 'required|string',
            'priority' => 'nullable|string|in:low,normal,high',
            'owner_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        $validated['tenant_id'] = Auth::user()->tenant_id;

        $deal = Deal::create($validated);

        app(\App\Services\ActivityLogService::class)->record(
            $deal,
            'created',
            'Negocio criado'
        );

        app(\App\Services\AiSuggestionService::class)->generateForDeal(
            $deal,
            Auth::user(),
            'deal_created'
        );

        if ($deal->stage === 'follow_up') {
            app(\App\Services\DealFollowUpService::class)->start($deal, Auth::user());
        }

        return redirect()->route('deals.index');
    }


    public function edit(Deal $deal)
    {
        $this->authorize('view', $deal);

        return inertia('Deals/Edit', [
            'deal' => new DealResource($deal->load(['entity', 'person', 'owner'])),

            'entities' => Entity::select('id', 'name')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->get(),

            'people' => Person::select('id', 'name', 'entity_id')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->get(),
        ]);
    }

    public function show(Deal $deal)
    {
        $this->authorize('view', $deal);

        return inertia('Deals/Show', [
            'deal' => new DealResource($deal->load(['entity', 'person', 'owner', 'proposal', 'followUp.emails', 'dealProducts.product'])),
            'products' => \App\Models\Product::select('id', 'name', 'price')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->orderBy('name')
                ->get(),
            'automation_next_activity' => $this->automationNextActivity($deal),
        ]);
    }

    private function automationNextActivity(Deal $deal): ?string
    {
        $rules = \App\Models\AutomationRule::where('active', true)->get();
        if ($rules->isEmpty()) {
            return null;
        }

        $last = \DB::table('activity_logs')
            ->where('loggable_type', Deal::class)
            ->where('loggable_id', $deal->id)
            ->max('created_at');
        $lastActivity = $last ? \Carbon\Carbon::parse($last) : $deal->created_at;

        $candidates = [];
        foreach ($rules as $rule) {
            if ($rule->stages && !in_array($deal->stage, $rule->stages)) {
                continue;
            }
            if ($rule->owners && !in_array($deal->owner_id, $rule->owners)) {
                continue;
            }
            $candidates[] = $lastActivity->copy()->addDays($rule->days_inactive);
        }

        if (empty($candidates)) {
            return null;
        }

        return collect($candidates)->sort()->first()?->toIso8601String();
    }

    public function update(Request $request, Deal $deal)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'entity_id' => 'nullable|exists:entities,id',
            'person_id' => 'nullable|exists:people,id',
            'value' => 'nullable|numeric',
            'stage' => 'required|string',
            'priority' => 'nullable|string|in:low,normal,high',
            'owner_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        $original = $deal->getOriginal();
        $oldStage = $deal->stage;
        $deal->update($validated);

        $changes = $this->diffDealChanges($original, $deal);
        $noteChanged = array_key_exists('notes', $changes);

        if ($noteChanged) {
            app(\App\Services\ActivityLogService::class)->record(
                $deal,
                'note_updated',
                'Nota atualizada',
                [
                    'notes' => $deal->notes,
                ]
            );
            unset($changes['notes']);
        }

        if (!empty($changes)) {
            app(\App\Services\ActivityLogService::class)->record(
                $deal,
                'updated',
                'Negocio atualizado',
                $changes
            );
        }

        app(\App\Services\AiSuggestionService::class)->generateForDeal(
            $deal,
            Auth::user(),
            'deal_updated'
        );

        if ($oldStage !== $deal->stage) {
            if ($deal->stage === 'follow_up') {
                app(\App\Services\DealFollowUpService::class)->start($deal, Auth::user());
            } else {
                app(\App\Services\DealFollowUpService::class)->stop($deal, 'stage_changed', Auth::user());
            }
        }

        return redirect()->route('deals.index');
    }


    public function destroy(Deal $deal)
    {
        $this->authorize('delete', $deal);

        $deal->delete();

        return redirect()->route('deals.index')
            ->with('success', 'Negócio removido.');
    }
    public function kanban(Request $request)
    {
        $filters = $request->only(['entity_id', 'owner_id', 'min_value', 'max_value', 'date_from', 'date_to']);

        return inertia('Deals/Index', [  // o 'Deals/Kanban' según tu ruta
            'stages'  => ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'],
            'deals'   => app(\App\Services\DealService::class)->kanban($filters),
            'users'   => \App\Models\User::select('id', 'name')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->orderBy('name')
                ->get(),
            'filters' => $filters, // para repopular los inputs al volver
        ]);
    }

    private function diffDealChanges(array $original, Deal $deal): array
    {
        $fields = [
            'title',
            'value',
            'stage',
            'owner_id',
            'priority',
            'notes',
            'entity_id',
            'person_id',
        ];

        $changes = [];
        foreach ($fields as $field) {
            $before = $original[$field] ?? null;
            $after = $deal->{$field};
            if ((string) $before === (string) $after) {
                continue;
            }
            $changes[$field] = [
                'from' => $before,
                'to' => $after,
            ];
        }

        return $changes;
    }

}
