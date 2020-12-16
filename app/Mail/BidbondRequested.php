<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BidbondRequested extends Mailable
{
    use Queueable, SerializesModels;

    public $bidbond, $document;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($bidbond, $document)
    {
        $this->bidbond = $bidbond;
        $this->document = $document;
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
