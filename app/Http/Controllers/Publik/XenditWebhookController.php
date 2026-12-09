<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Mail\WorkshopRegistrationNotice;
use App\Models\{Transaction, WorkshopRegistration};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class XenditWebhookController extends Controller
{
    // Endpoint: POST /webhook/xendit  (kecualikan dari CSRF di bootstrap/app.php)
    public function handle(Request $request)
    {
        $callbackToken = config('services.xendit.callback_token');
        $providedToken = (string) $request->header('x-callback-token', '');

        if (! $callbackToken || ! hash_equals($callbackToken, $providedToken)) {
            return response()->json(['message' => 'Token tidak valid'], 401);
        }

        $reg = WorkshopRegistration::with('workshop')->where('external_id', $request->input('external_id'))->first();
        // Xendit may send a sample payload while validating the webhook URL.
        // Unknown invoices are safe to ignore after authenticating the callback.
        if (! $reg) return response()->json(['message' => 'Diabaikan'], 200);

        $status = strtoupper((string) $request->input('status'));

        if (in_array($status, ['PAID', 'SETTLED'])) {
            $newlyPaid = $reg->status_pembayaran !== 'paid';
            $reg->update(array_filter([
                'status_pembayaran' => 'paid',
                'paid_at' => $reg->paid_at ?? now(),
                'payment_method' => $request->input('payment_method'),
                'payment_channel' => $request->input('payment_channel') ?: $request->input('bank_code'),
            ], fn ($value) => filled($value)));

            // Catat otomatis sebagai kas masuk (idempoten)
            Transaction::firstOrCreate(
                ['workshop_registration_id' => $reg->id],
                ['tipe' => 'masuk', 'kategori' => 'workshop', 'jumlah' => $reg->workshop->biaya * $reg->jumlah_peserta,
                 'tanggal' => today(), 'keterangan' => 'Pendaftaran workshop: ' . $reg->workshop->judul . ' - ' . $reg->nama]
            );

            if ($newlyPaid) {
                try {
                    Mail::to($reg->email)->send(new WorkshopRegistrationNotice($reg->fresh()->load('workshop')));
                } catch (Throwable $exception) {
                    report($exception);
                }
            }
        } elseif ($status === 'EXPIRED' && $reg->status_pembayaran === 'pending') {
            $reg->update(['status_pembayaran' => 'expired']);
        }

        return response()->json(['message' => 'OK']);
    }
}
