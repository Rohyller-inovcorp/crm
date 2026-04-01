<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deal;
use App\Services\DealService;
use App\Http\Resources\DealResource;
use App\Http\Requests\StoreDealRequest;
use App\Http\Requests\UpdateDealRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProposalMail;
class DealController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private DealService $service) {}

    public function index()
    {
        return DealResource::collection(
            $this->service->list(request()->all())
        );
    }

    public function store(StoreDealRequest $request)
    {
        $deal = $this->service->create($request->validated());
        return new DealResource($deal);
    }

    public function show(Deal $deal)
    {
        $this->authorize('view', $deal);
        return new DealResource($deal->load(['entity', 'person', 'owner']));
    }

    public function update(UpdateDealRequest $request, Deal $deal)
    {
        $this->authorize('update', $deal);
        $deal = $this->service->update($deal, $request->validated());
        return new DealResource($deal);
    }

    public function destroy(Deal $deal)
    {
        $this->authorize('delete', $deal);
        $this->service->delete($deal);
        return response()->noContent();
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
    public function kanban()
    {
        $this->authorize('viewAny', Deal::class);

        return response()->json(
            $this->service->kanban(request()->all())
        );
    }
    public function uploadProposal(Request $request, Deal $deal)
    {
        $this->authorize('update', $deal);

        $request->validate([
            'proposal' => 'required|file|mimes:pdf,doc,docx|max:5120'
        ]);

        $path = $request->file('proposal')->store('proposals', 'public');

        $deal->update([
            'proposal_path' => $path
        ]);

        // Log
        app(ActivityLogService::class)->record(
            $deal,
            'proposal_uploaded',
            "Proposta carregada"
        );

        return back()->with('success', 'Proposta carregada com sucesso.');
    }
    public function sendProposal(Request $request, Deal $deal)
{
    $this->authorize('update', $deal);

    $data = $request->validate([
        'to' => 'required|email',
        'subject' => 'required|string',
        'message' => 'required|string',
    ]);

    Mail::to($data['to'])->send(new ProposalMail($deal, $data));

    // Log
    app(ActivityLogService::class)->record(
        $deal,
        'proposal_sent',
        "Proposta enviada para {$data['to']}"
    );

    return back()->with('success', 'Proposta enviada com sucesso.');
}

}
