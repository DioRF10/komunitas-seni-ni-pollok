<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date'];

    public static function saldo(): int
    {
        return (int) static::where('tipe', 'masuk')->sum('jumlah') - (int) static::where('tipe', 'keluar')->sum('jumlah');
    }
}
