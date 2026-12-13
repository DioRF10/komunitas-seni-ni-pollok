<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Mail\WorkshopRegistrationNotice;
use App\Models\Workshop;
use App\Models\WorkshopRegistration;
use App\Models\Transaction;
use App\Services\WorkshopInvoiceExpiry;
use App\Services\XenditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class WorkshopController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'kategori' => 'nullable|in:Tari,Tabuh',
            'q' => 'nullable|string|max:100',
        ]);

        $workshops = Workshop::where('status', '!=', 'draft')
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(function ($query) use ($term) {
                $query->where('judul', 'like', "%{$term}%")
                    ->orWhere('deskripsi', 'like', "%{$term}%");
            }))
            ->when($filters['kategori'] ?? null, function ($query, $category) {
                $keywords = match ($category) {
                    'Tari' => ['tari'],
                    'Tabuh' => ['tabuh', 'karawitan', 'gamelan'],
                };

                $query->where(function ($query) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        $query->orWhere('judul', 'like', "%{$keyword}%")
                            ->orWhere('deskripsi', 'like', "%{$keyword}%");
                    }
                });
            })
            ->orderByDesc('tanggal')
            ->paginate(6)
            ->withQueryString();

        return view('publik.workshops', [
            'workshops' => $workshops,
            'kategori' => $filters['kategori'] ?? null,
            'q' => $filters['q'] ?? '',
        ]);
    }

    public function show(Workshop $workshop)
    {
        abort_if($workshop->status === 'draft', 404);

        return view('publik.workshop-show', compact('workshop'));
    }

    public function kuota(Workshop $workshop)
    {
        abort_if($workshop->status === 'draft', 404);

        return response()->json([
            'sisa' => $workshop->sisaKuota(),
            'status' => $workshop->statusPendaftaran(),
        ]);
    }

    public function register(Request $request, Workshop $workshop, XenditService $xendit)
    {
        abort_unless($workshop->statusPendaftaran() === 'pendaftaran_dibuka', 403, 'Pendaftaran workshop ini tidak sedang dibuka.');
        if ($workshop->kuota !== null && $workshop->sisaKuota() <= 0) {
            return back()->withErrors(['nama' => 'Kuota workshop sudah penuh.']);
        }

        $jumlahRule = 'required|integer|min:1'.($workshop->kuota !== null ? '|max:'.$workshop->sisaKuota() : '');
        $member = $request->user()?->role === 'anggota' ? $request->user()->member : null;

        if ($request->user()?->role === 'anggota') {
            abort_unless($member, 403, 'Data profil anggota tidak ditemukan.');

            $data = $request->validate(['jumlah_peserta' => $jumlahRule]);
            $data += [
                'nama' => $member->nama_lengkap,
                'email' => $request->user()->email,
                'no_whatsapp' => $member->no_whatsapp,
            ];
        } else {
            $data = $request->validate([
                'nama' => 'required|string|max:150',
                'email' => 'required|email',
                'no_whatsapp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
                'jumlah_peserta' => $jumlahRule,
            ], ['no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.']);
        }

        $reg = WorkshopRegistration::create($data + [
            'workshop_id' => $workshop->id,
            'jumlah_peserta' => $data['jumlah_peserta'],
            'member_id' => $member?->id,
            'external_id' => 'WS-'.$workshop->id.'-'.Str::upper(Str::random(8)),
        ]);
        unset($data['jumlah_peserta']);

        // Workshop gratis: langsung lunas, tanpa Xendit
        if ($workshop->biaya <= 0) {
            $reg->update(['status_pembayaran' => 'paid', 'paid_at' => now()]);
            $emailNotice = $this->sendRegistrationEmail($reg->fresh()->load('workshop'));

            return redirect()->route('workshop.sukses', $reg->external_id)->with('email_notice', $emailNotice);
        }

        try {
            $invoice = $xendit->createInvoice($reg->load('workshop'));
        } catch (\Throwable $e) {
            report($e);
            $reg->delete();

            return back()->withErrors(['nama' => 'Gagal membuat tagihan pembayaran. Periksa konfigurasi Xendit lalu coba lagi.']);
        }

        $reg->update(['xendit_invoice_id' => $invoice['id'], 'payment_url' => $invoice['invoice_url']]);

        // Simpan invoice, tampilkan status pendaftaran, dan biarkan peserta melanjutkan ke checkout dari sana.
        return redirect()->route('workshop.sukses', $reg->external_id);
    }

    private function sendRegistrationEmail(WorkshopRegistration $registration): string
    {
        try {
            Mail::to($registration->email)->send(new WorkshopRegistrationNotice($registration));
        } catch (Throwable $exception) {
            report($exception);

            return 'Pendaftaran berhasil, tetapi email konfirmasi belum dapat dikirim. Silakan hubungi pengurus.';
        }

        if (config('mail.default') === 'log') {
            return 'Email konfirmasi dibuat, tetapi mailer aplikasi masih mencatat email ke log.';
        }

        return 'Email konfirmasi dan PDF dikirim ke '.$registration->email.'.';
    }

    public function sukses(string $externalId, WorkshopInvoiceExpiry $invoiceExpiry, XenditService $xendit)
    {
        $reg = WorkshopRegistration::with('workshop')->where('external_id', $externalId)->firstOrFail();

        // The browser redirect can arrive before Xendit's webhook. Confirm with Xendit directly
        // so local development and delayed callbacks still show the completed payment.
        if ($reg->status_pembayaran === 'pending' && $reg->xendit_invoice_id) {
            try {
                $invoice = $xendit->getInvoice($reg->xendit_invoice_id);
                if (($invoice['external_id'] ?? null) === $reg->external_id
                    && in_array(Str::upper((string) ($invoice['status'] ?? '')), ['PAID', 'SETTLED'], true)) {
                    $newlyPaid = WorkshopRegistration::query()->whereKey($reg->id)
                        ->where('status_pembayaran', 'pending')
                        ->update(array_filter([
                        'status_pembayaran' => 'paid',
                        'paid_at' => $reg->paid_at ?? ($invoice['paid_at'] ?? now()),
                        'payment_method' => $invoice['payment_method'] ?? null,
                        'payment_channel' => $invoice['payment_channel'] ?? $invoice['bank_code'] ?? null,
                        ], fn ($value) => filled($value))) > 0;
                    $reg->refresh();

                    Transaction::firstOrCreate(
                        ['workshop_registration_id' => $reg->id],
                        ['tipe' => 'masuk', 'kategori' => 'workshop', 'jumlah' => $reg->workshop->biaya * $reg->jumlah_peserta,
                            'tanggal' => today(), 'keterangan' => 'Pendaftaran workshop: '.$reg->workshop->judul.' - '.$reg->nama]
                    );

                    if ($newlyPaid) {
                        try {
                            Mail::to($reg->email)->send(new WorkshopRegistrationNotice($reg->fresh()->load('workshop')));
                        } catch (Throwable $exception) {
                            report($exception);
                        }
                    }
                }
            } catch (Throwable $exception) {
                // Keep the status page available; the participant can retry the check.
                report($exception);
            }
        }

        $invoiceExpiry->expireOverdue();
        $reg->refresh();

        return view('publik.workshop-sukses', compact('reg'));
    }

    public function cancel(string $externalId, XenditService $xendit)
    {
        $reg = WorkshopRegistration::where('external_id', $externalId)->firstOrFail();

        if ($reg->status_pembayaran !== 'pending') {
            return back()->withErrors(['cancel' => 'Pendaftaran ini tidak lagi menunggu pembayaran.']);
        }

        try {
            if ($reg->xendit_invoice_id) {
                $xendit->expireInvoice($reg->xendit_invoice_id);
            }
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['cancel' => 'Tagihan belum dapat dibatalkan. Coba lagi atau hubungi pengurus.']);
        }

        $reg->update(['status_pembayaran' => 'batal', 'payment_url' => null]);

        return redirect()->route('workshop.sukses', $reg->external_id);
    }

    public function kwitansi(string $externalId)
    {
        $reg = WorkshopRegistration::with('workshop')->where('external_id', $externalId)->firstOrFail();
        abort_unless($reg->status_pembayaran === 'paid', 404);

        $pdf = Pdf::loadView('publik.workshop-kwitansi-pdf', compact('reg'))
            ->setPaper('a5', 'portrait');

        return $pdf->stream('bukti-pembayaran-'.$reg->external_id.'.pdf');
    }
}
