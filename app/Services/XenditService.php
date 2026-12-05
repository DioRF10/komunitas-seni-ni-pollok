<?php

namespace App\Services;

use App\Models\WorkshopRegistration;
use Illuminate\Support\Facades\Http;

/**
 * Integrasi Xendit Payment Link (Invoice API) - MODE TEST.
 * Alur: buat invoice -> peserta diarahkan ke invoice_url -> Xendit kirim webhook.
 */
class XenditService
{
    public function createInvoice(WorkshopRegistration $reg): array
    {
        $response = Http::withBasicAuth(config('services.xendit.secret_key'), '')
            ->post('https://api.xendit.co/v2/invoices', [
                'external_id' => $reg->external_id,
                'amount' => (int) $reg->workshop->biaya * $reg->jumlah_peserta,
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
