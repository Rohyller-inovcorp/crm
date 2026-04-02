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
    public function index()
    {
        return inertia('Deals/Index', [
            'deals' => DealResource::collection(
                Deal::with(['entity', 'person', 'owner'])
                    ->where('tenant_id', Auth::user()->tenant_id)
                    ->orderBy('created_at', 'desc')
                    ->get()
            ),
            'stages' => [
                'lead',
                'proposta',
                'negociacao',
                'follow_up',
                'ganho',
                'perdido',
            ],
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
        'owner_id' => 'required|exists:users,id',
        'notes' => 'nullable|string',
    ]);

    $validated['tenant_id'] = Auth::user()->tenant_id;

    Deal::create($validated);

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

   public function update(Request $request, Deal $deal)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'entity_id' => 'nullable|exists:entities,id',
        'person_id' => 'nullable|exists:people,id',
        'value' => 'nullable|numeric',
        'stage' => 'required|string',
        'owner_id' => 'required|exists:users,id',
        'notes' => 'nullable|string',
    ]);

    $deal->update($validated);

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
        $filters = $request->only(['entity_id', 'owner_id']);

        return inertia('Deals/Kanban', [
            'stages' => ['lead', 'proposta', 'negociacao', 'follow_up', 'ganho', 'perdido'],
            'deals'  => app(\App\Services\DealService::class)->kanban($filters),
        ]);
    }
}
