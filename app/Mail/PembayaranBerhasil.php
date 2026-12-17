<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PembayaranBerhasil extends Mailable
{
    use Queueable, SerializesModels;

    public $nama;
    public $nama_event;
    public $id_pembayaran;
    public $total_pembayaran;
    public $status_pembayaran;

    public function __construct($nama, $nama_event, $id_pembayaran, $total_pembayaran, $status_pembayaran)
    {
        $this->nama = $nama;
        $this->nama_event = $nama_event;
        $this->id_pembayaran = $id_pembayaran;
        $this->total_pembayaran = $total_pembayaran;
        $this->status_pembayaran = $status_pembayaran;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bukti Pembayaran Berhasil'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.pembayaran_berhasil'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}