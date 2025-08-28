<?php

namespace App\Mail;

use App\Models\Page;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RecoveryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $page;

    /**
     * Create a new message instance.
     *
     * @param  \Illuminate\Support\Collection  $page
     * @return void
     */
    public function __construct($page)
    {
        $this->page = $page;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Recuperação de Links de Páginas')
                    ->view('emails.recovery')
                    ->with(['page' => $this->page]);
    }
}