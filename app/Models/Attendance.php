<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $guarded = [];
    protected $casts = ['izin_dari_anggota' => 'boolean', 'dicatat_pengurus' => 'boolean'];

    public function activity() { return $this->belongsTo(Activity::class); }
    public function member() { return $this->belongsTo(Member::class); }
}
