<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class OxxoFile extends Mailable
{
    use Queueable, SerializesModels;

    public $referencia, $monto;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($referencia, $monto)
    {
      $this->referencia = $referencia;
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
                  ->view('fichaOxxo', [
                      'reference' => $this->referencia,
                      'amount' => $this->monto
                  ]);
    }
}
