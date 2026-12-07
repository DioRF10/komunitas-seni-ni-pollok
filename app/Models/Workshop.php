<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Workshop extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date', 'tanggal_buka_pendaftaran' => 'date', 'tanggal_tutup_pendaftaran' => 'date', 'tanggal_selesai' => 'date'];

    public function registrations() { return $this->hasMany(WorkshopRegistration::class); }

    public function sisaKuota(): ?int
    {
        if ($this->kuota === null) return null;
        $terpakai = $this->registrations()->whereIn('status_pembayaran', ['pending', 'paid'])->sum('jumlah_peserta');
        return max(0, $this->kuota - $terpakai);
    }

    public function statusPendaftaran(): string
    {
        if ($this->status === 'draft') return 'draft';
        if (in_array($this->status, ['dibatalkan', 'batal'], true)) return 'dibatalkan';

        $hariIni = now()->startOfDay();
        $mulai = Carbon::parse($this->tanggal)->startOfDay();
        $selesai = Carbon::parse($this->tanggal_selesai ?? $this->tanggal)->startOfDay();

        if ($hariIni->gt($selesai)) return 'selesai';
        if ($hariIni->betweenIncluded($mulai, $selesai)) return 'berlangsung';
        if ($this->tanggal_tutup_pendaftaran && $hariIni->gt($this->tanggal_tutup_pendaftaran->copy()->startOfDay())) return 'pendaftaran_ditutup';
        if ($this->kuota !== null && $this->sisaKuota() === 0) return 'kuota_penuh';
        if ($this->tanggal_buka_pendaftaran && $hariIni->lt($this->tanggal_buka_pendaftaran->copy()->startOfDay())) return 'segera_dibuka';

        return 'pendaftaran_dibuka';
    }

    public function labelStatusPendaftaran(): string
    {
        return [
            'draft' => 'Draft', 'dibatalkan' => 'Dibatalkan', 'selesai' => 'Selesai',
            'berlangsung' => 'Berlangsung', 'pendaftaran_ditutup' => 'Pendaftaran Ditutup',
            'kuota_penuh' => 'Kuota Penuh', 'segera_dibuka' => 'Segera Dibuka',
            'pendaftaran_dibuka' => 'Pendaftaran Dibuka',
        ][$this->statusPendaftaran()];
    }
}
