<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldBeUnique;

// class VerifyEmail extends Mailable implements ShouldBeUnique
class VerifyEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    // public function __construct($kirim)
    public function __construct($data)
    {
        $this->kirim = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Konfirmasi Email')
                    ->markdown('email.verify')
                    ->with('nama', $this->kirim['nama'])
                    ->with('url', $this->kirim['url'])
                    ->with('app', $this->kirim['app']->nama_app);
    }
}
