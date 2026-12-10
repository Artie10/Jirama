<?php

namespace App\Mail;

use App\Models\Dossier;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DemandeRefuseeMail extends Mailable
{
    use Queueable, SerializesModels;

    public Dossier $dossier;
    public string $motif;

    public function __construct(Dossier $dossier, string $motif)
    {
        $this->dossier = $dossier;
        $this->motif = $motif;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Refus de votre demande de branchement d’eau',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.demande-refusee',
        );
    }
}
