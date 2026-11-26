<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\{Workshop, WorkshopRegistration};
use App\Services\XenditService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorkshopController extends Controller
{
    public function index() { return view('publik.workshops', ['workshops' => Workshop::where('status', '!=', 'draft')->orderByDesc('tanggal')->paginate(9)]); }

    public function show(Workshop $workshop) { abort_if($workshop->status === 'draft', 404); return view('publik.workshop-show', compact('workshop')); }

    public function register(Request $request, Workshop $workshop, XenditService $xendit)
    {
        abort_unless($workshop->status === 'dibuka', 403, 'Pendaftaran workshop ini sudah ditutup.');
        if ($workshop->kuota !== null && $workshop->sisaKuota() <= 0) {
            return back()->withErrors(['nama' => 'Kuota workshop sudah penuh.']);
        }

        $data = $request->validate([
            'nama' => 'required|string|max:150',
            'email' => 'required|email',
            'no_whatsapp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
        ], ['no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.']);

        $reg = WorkshopRegistration::create($data + [
            'workshop_id' => $workshop->id,
            'member_id' => optional(optional($request->user())->member)->id,
            'external_id' => 'WS-' . $workshop->id . '-' . Str::upper(Str::random(8)),
        ]);

        // Workshop gratis: langsung lunas, tanpa Xendit
        if ($workshop->biaya <= 0) {
            $reg->update(['status_pembayaran' => 'paid', 'paid_at' => now()]);
            return redirect()->route('workshop.sukses', $reg->external_id);
        }

        try {
            $invoice = $xendit->createInvoice($reg->load('workshop'));
        } catch (\Throwable $e) {
            report($e);
            $reg->delete();
            return back()->withErrors(['nama' => 'Gagal membuat tagihan pembayaran. Silakan coba lagi.']);
        }

        $reg->update(['xendit_invoice_id' => $invoice['id'], 'payment_url' => $invoice['invoice_url']]);
        return redirect()->away($invoice['invoice_url']);
    }

    public function sukses(string $externalId)
    {
        $reg = WorkshopRegistration::with('workshop')->where('external_id', $externalId)->firstOrFail();
        return view('publik.workshop-sukses', compact('reg'));
    }
}
