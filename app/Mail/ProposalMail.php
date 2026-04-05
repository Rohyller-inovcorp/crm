<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Deal;
use Illuminate\Support\Facades\Storage;
class ProposalMail extends Mailable
{
    use Queueable, SerializesModels;

    public Deal $deal;
    public array $data;

    public function __construct(Deal $deal, array $data)
    {
        $this->deal = $deal;
        $this->data = $data ?? [];
    }

    public function build()
{
    $path = $this->deal->proposal_path ?? $this->deal->proposal?->file_path;
    $subject = $this->data['subject'] ?? 'Proposta';
    $message = $this->data['message'] ?? '';

    $filePath = Storage::path($path);

    return $this->subject($subject)
        ->view('emails.proposal')
        ->with(['messageBody' => $message])
        ->attach($filePath);
}

}
