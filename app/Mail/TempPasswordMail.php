<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class TempPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $tempPassword;

    public function __construct(User $user, string $tempPassword)
    {
        $this->user = $user;
        $this->tempPassword = $tempPassword;
    }

    public function build()
    {
        return $this->subject('Vos accès -ROBSPORT Stocks')
            ->markdown('emails.users.temp_password');
    }
}
