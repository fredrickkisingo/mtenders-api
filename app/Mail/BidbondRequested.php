<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BidbondRequested extends Mailable
{
    use Queueable, SerializesModels;

    public $pdf, $document, $bidbond;

    /**
     * Create a new message instance.
     *
     * @param $pdf
     * @param $document
     * @param $bidbond
     * @return void
     */
    public function __construct($pdf, $document, $bidbond = null)
    {
        $this->pdf = $pdf;
        $this->document = $document;
        $this->bidbond = $bidbond;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.html.bidbond-requested')
            ->attach($this->document, [
                'as' => 'bidbond.pdf',
                'mime' => 'application.pdf'
            ]);
    }
}
