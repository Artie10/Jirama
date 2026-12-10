<?php

namespace App\Mail;

use App\Models\Dossier;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DevisDisponibleMail extends Mailable
{
    use Queueable, SerializesModels;

    public Dossier $dossier;
    public array $prestations;
    public int $totalHT;
    public int $tva;
    public int $totalTTC;

    public function __construct(
        Dossier $dossier,
        array $prestations,
        int $totalHT,
        int $tva,
        int $totalTTC
    ) {
        $this->dossier = $dossier;
        $this->prestations = $prestations;
        $this->totalHT = $totalHT;
        $this->tva = $tva;
        $this->totalTTC = $totalTTC;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre devis de branchement d’eau est disponible'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.devis-disponible'
        );
    }
}
