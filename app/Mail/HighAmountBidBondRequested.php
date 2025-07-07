<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class HighAmountBidBondRequested extends Mailable
{
    use Queueable, SerializesModels;

    public $amount, $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($amount, $user)
    {
        $this->amount = $amount;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('High Amount Bidbond Request Notification')
                   ->view('mail.html.high_amount_bidbond_requested');
    }

}
