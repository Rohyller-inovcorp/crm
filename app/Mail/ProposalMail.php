<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Deal;
class ProposalMail extends Mailable
{
    use Queueable, SerializesModels;

    public Deal $deal;
    public array $data;

    public function __construct(Deal $deal, array $data)
    {
        $this->deal = $deal;
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Proposal Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'view.name',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
    public function build()
{
    return $this->subject($this->data['subject'])
        ->view('emails.proposal')
        ->with(['messageBody' => $this->data['message']])
        ->attach(storage_path("app/public/{$this->deal->proposal_path}"));
}

}
