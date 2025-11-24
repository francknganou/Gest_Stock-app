<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmployeCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nom;
    public $email;
    public $passwordPlain;
    public $loginUrl;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(string $nom, string $email, string $passwordPlain, string $loginUrl)
    {
        $this->nom = $nom;
        $this->email = $email;
        $this->passwordPlain = $passwordPlain;
        $this->loginUrl = $loginUrl;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Vos identifiants de connexion')
                    ->markdown('emails.employes.credentials');
    }
}
