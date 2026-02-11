<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PreventionAlerteEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $animal;
    public $contenu;
    public $sujet;

    public function __construct($animal, $contenu, $sujet)
    {
        $this->animal = $animal;
        $this->contenu = $contenu;
        $this->sujet = $sujet;
    }

    public function build()
    {
        $contenuHtml = nl2br($this->contenu);

        return $this->subject($this->sujet)
                    ->view('emails.prevention_alerte')
                    ->with([
                        'contenu' => $contenuHtml,
                        'animal' => $this->animal
                    ]);
    }
}