<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Workshop, WorkshopRegistration};
use App\Services\WorkshopInvoiceExpiry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class WorkshopController extends Controller
{
    private function rules(): array
    {
        return [
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'tanggal_buka_pendaftaran' => 'nullable|date',
            'tanggal_tutup_pendaftaran' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal',
            'waktu_mulai' => 'nullable|date_format:H:i',
            'waktu_selesai' => 'nullable|date_format:H:i|after:waktu_mulai',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'lokasi' => 'required|string|max:150',
            'biaya' => 'required|integer|min:0',
            'kuota' => 'nullable|integer|min:1',
            'pengumuman' => 'nullable|string',
            'yang_didapat' => 'nullable|string|max:5000',
            'status' => 'required|in:draft,dibuka,ditutup,selesai,dibatalkan',
        ];
    }

    public function index(WorkshopInvoiceExpiry $invoiceExpiry)
    {
        $invoiceExpiry->expireOverdue();

        return view('admin.workshops.index', [
            'workshops' => Workshop::withCount([
                'registrations as lunas_count' => fn ($q) => $q->where('status_pembayaran', 'paid'),
                'registrations as total_count',
            ])->orderByDesc('tanggal')->paginate(12),
        ]);
    }

    public function verifyPayment(Request $request, WorkshopInvoiceExpiry $invoiceExpiry)
    {
        $invoiceExpiry->expireOverdue();

        $data = $request->validate([
            'external_id' => 'nullable|string|max:100',
        ]);
        $externalId = trim((string) ($data['external_id'] ?? ''));
        $registration = $externalId !== ''
            ? WorkshopRegistration::with('workshop')->where('external_id', $externalId)->first()
            : null;
        $statusLabel = null;
        $statusClass = null;

        if ($registration) {
            $status = Str::lower((string) $registration->status_pembayaran);
            $gratis = (int) $registration->workshop->biaya <= 0;
            $xenditConfirmed = $status === 'paid'
                && $registration->paid_at !== null
                && ($gratis || filled($registration->xendit_invoice_id));

            $statusLabel = match (true) {
                $status === 'paid' && $gratis => 'Gratis — tidak memerlukan pembayaran',
                $xenditConfirmed => 'Pembayaran Terverifikasi',
                $status === 'paid' => 'Lunas, konfirmasi pembayaran belum lengkap',
                in_array($status, ['pending', 'unpaid', 'belum_bayar'], true) => 'Belum Dibayar',
                in_array($status, ['failed', 'failure', 'gagal'], true) => 'Gagal',
                in_array($status, ['expired', 'kedaluwarsa'], true) => 'Kedaluwarsa',
                in_array($status, ['batal', 'cancelled', 'canceled', 'dibatalkan'], true) => 'Dibatalkan',
                in_array($status, ['refund_pending', 'refund_pending_confirmation'], true) => 'Refund Diproses',
                in_array($status, ['refund', 'refunded', 'direfund'], true) => 'Direfund',
                default => Str::headline(str_replace('_', ' ', $status)),
            };
            $statusClass = $xenditConfirmed
                ? 'border-emerald-200 bg-emerald-50 text-emerald-900'
                : (in_array($status, ['pending', 'unpaid', 'belum_bayar'], true)
                    ? 'border-amber-200 bg-amber-50 text-amber-900'
                    : (in_array($status, ['failed', 'failure', 'gagal', 'expired', 'kedaluwarsa', 'batal', 'cancelled', 'canceled', 'dibatalkan', 'refund', 'refunded', 'direfund'], true)
                        ? 'border-red-200 bg-red-50 text-red-900'
                        : 'border-ink/10 bg-cream text-ink/75'));

            if ($status === 'paid' && $gratis) {
                $statusClass = 'border-sky-200 bg-sky-50 text-sky-900';
            }
        }

        return view('admin.workshops.verify-payment', [
            'externalId' => $externalId,
            'registration' => $registration,
            'statusLabel' => $statusLabel,
            'statusClass' => $statusClass,
        ]);
    }

    public function create() { return view('admin.workshops.form', ['workshop' => new Workshop(['status' => 'dibuka', 'biaya' => 0])]); }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        if ($request->hasFile('foto')) $data['foto_path'] = $request->file('foto')->store('workshops', 'public');
        unset($data['foto']);
        Workshop::create($data);
        return redirect()->route('admin.workshops.index')->with('status', 'Workshop ditambahkan.');
    }

    public function show(Workshop $workshop, WorkshopInvoiceExpiry $invoiceExpiry)
    {
        $invoiceExpiry->expireOverdue();

        return view('admin.workshops.show', ['workshop' => $workshop, 'registrations' => $workshop->registrations()->latest()->get()]);
    }

    public function edit(Workshop $workshop) { return view('admin.workshops.form', compact('workshop')); }

    public function update(Request $request, Workshop $workshop)
    {
        $data = $request->validate($this->rules());
        if ($request->hasFile('foto')) {
            if ($workshop->foto_path) Storage::disk('public')->delete($workshop->foto_path);
            $data['foto_path'] = $request->file('foto')->store('workshops', 'public');
        }
        unset($data['foto']);
        $workshop->update($data);
        return redirect()->route('admin.workshops.index')->with('status', 'Workshop diperbarui.');
    }

    public function destroy(Workshop $workshop)
    {
        $workshop->delete();
        return back()->with('status', 'Workshop dihapus.');
    }

    public function verifikasi(WorkshopRegistration $registration)
    {
        abort_unless($registration->status_pembayaran === 'paid', 422, 'Hanya peserta yang sudah membayar yang dapat diverifikasi.');
        $registration->update(['terverifikasi' => true]);
        return back()->with('status', 'Bukti pembayaran ditandai sudah diperiksa.');
    }

    public function hadir(WorkshopRegistration $registration)
    {
        abort_unless($registration->terverifikasi, 422, 'Verifikasi peserta terlebih dahulu.');
        $registration->update(['hadir' => ! $registration->hadir]);
        return back();
    }
}
