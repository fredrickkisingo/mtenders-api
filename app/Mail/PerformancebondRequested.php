<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PerformancebondRequested extends Mailable
{
    use Queueable, SerializesModels;

    public $performancebond, $document;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($performancebond, $document)
    {
        $this->performancebond = $performancebond;
        $this->document = $document;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.html.performancebond-requested')
            ->attach($this->document, [
                'as' => 'performancebond.pdf',
                'mime' => 'application.pdf'
            ]);
    }
}
