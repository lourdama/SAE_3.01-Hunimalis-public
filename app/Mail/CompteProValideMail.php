<?php

namespace App\Mail;

use App\Models\Professionnel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompteProValideMail extends Mailable
{
    use Queueable, SerializesModels;

    public Professionnel $professionnel;

    public function __construct(Professionnel $professionnel)
    {
        $this->professionnel = $professionnel;
    }

    public function build()
    {
        return $this
            ->subject('Votre compte Hunimalis a été validé')
            ->view('emails.pros.compte_valide');
    }
}
