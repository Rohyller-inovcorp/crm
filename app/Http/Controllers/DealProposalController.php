<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deal;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProposalMail;
use Illuminate\Support\Facades\Storage;

use App\Services\ActivityLogService;
class DealProposalController extends Controller
{
    public function upload(Request $request, Deal $deal)
    {
        $request->validate([
            'proposal' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $file = $request->file('proposal');
        $path = $file->store('proposals');

        // Remove proposta anterior
        $deal->proposal()->delete();

        $deal->proposal()->create([
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
        ]);

        $deal->proposal_path = $path;
        $deal->save();

        app(ActivityLogService::class)->record(
            $deal,
            'proposal_uploaded',
            'Proposta carregada',
            [
                'file_name' => $deal->proposal?->file_name ?? $file->getClientOriginalName(),
            ]
        );

        return back()->with('success', 'Proposta carregada com sucesso.');
    }

    public function send(Request $request, Deal $deal)
    {
        $validated = $request->validate([
            'to' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $path = $deal->proposal_path ?? $deal->proposal?->file_path;

        if (!$path || !Storage::exists($path)) {
            return back()->with('error', 'Nenhuma proposta encontrada para enviar.');
        }

        Mail::to($validated['to'])->send(new ProposalMail($deal, $validated));

        app(ActivityLogService::class)->record(
            $deal,
            'proposal_sent',
            "Proposta enviada para {$validated['to']}",
            [
                'email' => [
                    'to' => $validated['to'],
                    'subject' => $validated['subject'],
                    'body' => $validated['message'],
                    'attachments' => [
                        [
                            'name' => $deal->proposal?->file_name ?? basename($path),
                            'download_url' => route('deals.proposal.download', $deal),
                        ]
                    ],
                ],
            ]
        );

        return back()->with('success', 'Proposta enviada com sucesso.');
    }

    public function download(Deal $deal)
    {
        $path = $deal->proposal_path ?? $deal->proposal?->file_path;

        if (!$path || !\Illuminate\Support\Facades\Storage::exists($path)) {
            abort(404);
        }

        $name = $deal->proposal?->file_name ?? basename($path);

        return \Illuminate\Support\Facades\Storage::download($path, $name);
    }
}
