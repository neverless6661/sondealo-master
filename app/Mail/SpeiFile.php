<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SpeiFile extends Mailable
{
    use Queueable, SerializesModels;

    public $clabe, $monto;
    /**
     * Create a new message instance.
     *
     * @return void
     */
     public function __construct($clabe, $monto)
     {
       $this->clabe = $clabe;
       $this->monto = $monto;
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
                  ->view('speiCard', [
                      'clabe' => $this->clabe,
                      'monto' => $this->monto
                  ]);
    }
}
