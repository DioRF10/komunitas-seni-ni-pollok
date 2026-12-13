<?php

namespace App\Services;

use App\Models\WorkshopRegistration;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Integrasi Xendit Payment Link (Invoice API) - MODE TEST.
 * Alur: buat invoice -> peserta diarahkan ke invoice_url -> Xendit kirim webhook.
 */
class XenditService
{
    public function getInvoice(string $invoiceId): array
    {
        $secretKey = config('services.xendit.secret_key');
        if (! $secretKey) {
            throw new RuntimeException('XENDIT_SECRET_KEY belum dikonfigurasi.');
        }

        return Http::timeout(20)->withBasicAuth($secretKey, '')
            ->get('https://api.xendit.co/v2/invoices/'.rawurlencode($invoiceId))
            ->throw()
            ->json();
    }

    public function expireInvoice(string $invoiceId): void
    {
        $secretKey = config('services.xendit.secret_key');
        if (! $secretKey) {
            throw new RuntimeException('XENDIT_SECRET_KEY belum dikonfigurasi.');
        }

        Http::timeout(20)->withBasicAuth($secretKey, '')
            ->post('https://api.xendit.co/invoices/'.rawurlencode($invoiceId).'/expire!')
            ->throw();
    }

    public function createInvoice(WorkshopRegistration $reg): array
    {
        $secretKey = config('services.xendit.secret_key');
        if (! $secretKey) {
            throw new RuntimeException('XENDIT_SECRET_KEY belum dikonfigurasi.');
        }

        $response = Http::timeout(20)->withBasicAuth($secretKey, '')
            ->post('https://api.xendit.co/v2/invoices', [
                'external_id' => $reg->external_id,
                'amount' => (int) $reg->workshop->biaya * $reg->jumlah_peserta,
                'currency' => 'IDR',
                'payer_email' => $reg->email,
                'description' => 'Pendaftaran workshop: ' . $reg->workshop->judul,
                'success_redirect_url' => route('workshop.sukses', $reg->external_id),
                'failure_redirect_url' => route('workshop.show', $reg->workshop_id),
                'invoice_duration' => 86400, // 24 jam
            ]);

        $response->throw();

        return $response->json(); // berisi id, invoice_url, status
    }
}
