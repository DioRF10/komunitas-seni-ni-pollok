<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date'];

    public function registrations() { return $this->hasMany(WorkshopRegistration::class); }

    public function sisaKuota(): ?int
    {
        if ($this->kuota === null) return null;
        $terpakai = $this->registrations()->whereIn('status_pembayaran', ['pending', 'paid'])->sum('jumlah_peserta');
        return max(0, $this->kuota - $terpakai);
    }
}
