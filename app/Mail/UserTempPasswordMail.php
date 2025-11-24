<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;
use Carbon\Carbon;

class UserTempPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public User $user;
    public string $plainPassword;

    public function __construct(User $user, string $plainPassword)
    {
        $this->user = $user;
        $this->plainPassword = $plainPassword;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Vos identifiants temporaires — ROBSPORT Stocks')
            ->markdown('emails.users.temp_password', [
                'user' => $this->user,
                'plainPassword' => $this->plainPassword,
                'expiresAt' => optional($this->user->password_expires_at)->format('d/m/Y H:i'),
                'loginUrl' => route('login'),
            ]);
    }
}
