<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NotifDaftarMail extends Mailable
{
    public $namaUser;
    public $nomorMember;

    public function __construct($namaUser, $nomorMember)
    {
        $this->namaUser = $namaUser;
        $this->nomorMember = $nomorMember;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pendaftaran Berhasil',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notif-daftar',
        );
    }
}