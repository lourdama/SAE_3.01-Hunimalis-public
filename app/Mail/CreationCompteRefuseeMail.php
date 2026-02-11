<?php

namespace App\Mail;

use App\Models\Professionnel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CreationCompteRefuseeMail extends Mailable
{
    use Queueable, SerializesModels;

    public Professionnel $professionnel;

    public function __construct(Professionnel $professionnel)
    {
        $this->professionnel = $professionnel;
    }

    public function build()
    {
        return $this->subject('Refus de votre demande de création de compte Hunimalis')
            ->view('emails.service_clientele.creation_refusee');
    }
}
