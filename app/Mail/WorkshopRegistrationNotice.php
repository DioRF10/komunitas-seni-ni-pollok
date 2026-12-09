<?php

namespace App\Mail;

use App\Models\WorkshopRegistration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WorkshopRegistrationNotice extends Mailable
{
    use Queueable, SerializesModels;

    public bool $paymentVerified;
    public bool $freeRegistration;

    public function __construct(public WorkshopRegistration $registration)
    {
        $this->registration->loadMissing('workshop');
        $this->freeRegistration = (int) $this->registration->workshop->biaya <= 0;
        $this->paymentVerified = ! $this->freeRegistration
            && $this->registration->status_pembayaran === 'paid'
            && $this->registration->paid_at !== null
            && filled($this->registration->xendit_invoice_id);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->paymentVerified
                ? 'Pembayaran workshop terverifikasi - '.$this->registration->workshop->judul
                : 'Konfirmasi pendaftaran workshop - '.$this->registration->workshop->judul,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.workshop-registration',
            with: [
                'paymentVerified' => $this->paymentVerified,
                'freeRegistration' => $this->freeRegistration,
                'registrationUrl' => route('workshop.sukses', $this->registration->external_id),
            ],
        );
    }

    public function attachments(): array
    {
        $view = $this->paymentVerified
            ? 'publik.workshop-kwitansi-pdf'
            : 'publik.workshop-registration-pdf';
        $filename = $this->paymentVerified
            ? 'bukti-pembayaran-'.$this->registration->external_id.'.pdf'
            : 'bukti-pendaftaran-'.$this->registration->external_id.'.pdf';

        return [
            Attachment::fromData(
                fn () => Pdf::loadView($view, ['reg' => $this->registration])
                    ->setPaper('a5', 'portrait')
                    ->output(),
                $filename,
            )->withMime('application/pdf'),
        ];
    }
}
