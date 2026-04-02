<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entity;
use App\Services\EntityService;
use App\Http\Resources\EntityResource;
use App\Http\Requests\StoreEntityRequest;
use App\Http\Requests\UpdateEntityRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class EntityController extends Controller
{
    use AuthorizesRequests;
    public function __construct(private EntityService $service) {}

    public function index()
    {
        $filters = request()->only(['search', 'vat', 'status']);

        return inertia('Entities/Index', [
            'entities' => EntityResource::collection(
                Entity::query()
                    ->when(
                        $filters['search'] ?? null,
                        fn($q, $v) =>
                        $q->where('name', 'like', "%$v%")
                    )
                    ->when(
                        $filters['vat'] ?? null,
                        fn($q, $v) =>
                        $q->where('vat', $v)
                    )
                    ->when(
                        $filters['status'] ?? null,
                        fn($q, $v) =>
                        $q->where('status', $v)
                    )
                    ->paginate(20)
                    ->withQueryString()
            ),
            'filters' => $filters,
        ]);
    }



    public function store(StoreEntityRequest $request)
    {
        $this->authorize('create', Entity::class);

        Entity::create([
            ...$request->validated(),
            'tenant_id' => Auth::user()->tenant_id,
        ]);

        return redirect()->route('entities.index');
    }


    public function show(Entity $entity)
    {
        return inertia('Entities/Show', [
            'entity' => $entity,
            'deals' => $entity->deals()
                ->with('owner')
                ->orderBy('created_at', 'desc')
                ->get()
        ]);
    }


    public function destroy(Entity $entity)
    {
        $this->authorize('delete', $entity);
        $this->service->delete($entity);
        return response()->noContent();
    }
    /**
     * Display a listing of the resource.
     */

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Entities/Create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Entity $entity)
    {
        $this->authorize('view', $entity);

        return inertia('Entities/Edit', [
            'entity' => new EntityResource($entity)
        ]);
    }

    public function update(UpdateEntityRequest $request, Entity $entity)
    {
        $this->authorize('update', $entity);
        $this->service->update($entity, $request->validated());

        return redirect()->route('entities.index');
    }
}
