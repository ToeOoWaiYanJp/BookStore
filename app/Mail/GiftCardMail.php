<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GiftCardMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;
    public $name;

    public $value;

    public $message;

    /**
     * Create a new message instance.
     */
    public function __construct($code, $name, $value, $message)
    {
        $this->code = $code;
        $this->name = $name;
        $this->value = $value;
        $this->message = $message;
    }

    public function build()
    {
        $code = $this->code;
        $name = $this->name;
        $value = $this->value;
        $message = $this->message;
        return $this->markdown('User.Email.gift-card-mail', compact('code','name','value','message'));
    }
}
