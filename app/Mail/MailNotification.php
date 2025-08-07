<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class MailNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $messageMail, $title;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($title, $messageMail, $targetTitle, $targetLink)
    {
        $this->messageMail = $messageMail;
        $this->title = $title;
        $this->targetTitle = $targetTitle;
        $this->targetLink = $targetLink;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('sondearegistro@gmail.com')
                    ->subject('SONDEALO, Notificación')
                    ->view('email_notification', [
                        'title' => $this->title,
                        'messageMail' => $this->messageMail,
                        'targetTitle' => $this->targetTitle,
                        'targetLink'  => $this->targetLink
                    ]);
    }
}
