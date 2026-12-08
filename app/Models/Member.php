<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'persetujuan_aturan' => 'boolean',
        'persetujuan_data_pribadi' => 'boolean',
    ];

    public static function normalizeWhatsapp(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number);

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dues()
    {
        return $this->hasMany(Due::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function trainingAvailabilities()
    {
        return $this->hasMany(TrainingAvailability::class);
    }

    public function events()
    {
        return $this->belongsToMany(Event::class);
    }
}
