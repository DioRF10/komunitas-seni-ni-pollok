<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Activity, Attendance, Due, Member, Transaction, WorkshopRegistration};
use App\Services\WorkshopInvoiceExpiry;

class DashboardController extends Controller
{
    public function index(WorkshopInvoiceExpiry $invoiceExpiry)
    {
        $invoiceExpiry->expireOverdue();
        $periode = now()->format('Y-m');
        $totalAbsen = Attendance::where('dicatat_pengurus', true)->orWhere('izin_dari_anggota', true)->count();

        return view('admin.dashboard', [
            'periode' => $periode,
            'anggotaAktif' => Member::where('status', 'aktif')->count(),
            'anggotaPending' => Member::where('status', 'pending')->count(),
            'anggotaNonaktif' => Member::where('status', 'nonaktif')->count(),
            'iuranLunas' => Due::where('periode', $periode)->where('status', 'lunas')->count(),
            'iuranBelum' => Due::where('periode', $periode)->where('status', '!=', 'lunas')->count(),
            'menungguVerifikasi' => Due::where('status', 'menunggu_verifikasi')->count(),
            'masuk' => Transaction::where('tipe', 'masuk')->sum('jumlah'),
            'keluar' => Transaction::where('tipe', 'keluar')->sum('jumlah'),
            'saldo' => Transaction::saldo(),
            'workshopLunas' => WorkshopRegistration::where('status_pembayaran', 'paid')->count(),
            'workshopPending' => WorkshopRegistration::where('status_pembayaran', 'pending')->count(),
            'persenHadir' => $totalAbsen ? round(Attendance::where('status', 'hadir')->where('dicatat_pengurus', true)->count() / $totalAbsen * 100) : null,
            'kegiatan' => Activity::whereDate('tanggal', '>=', today())->orderBy('tanggal')->take(5)->get(),
        ]);
    }
}
