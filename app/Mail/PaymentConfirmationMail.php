<?php

namespace App\Mail;

use App\Models\Page;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $page;

    /**
     * Create a new message instance.
     *
     * @param  Page  $page
     * @return void
     */
    public function __construct(Page $page)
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
        return $this->subject('Pagamento Confirmado - Sua Página Está Pronta!')
                    ->view('emails.payment-confirmation')
                    ->with(['page' => $this->page]);
    }
}

