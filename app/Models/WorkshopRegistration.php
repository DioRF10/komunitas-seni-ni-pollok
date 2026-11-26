<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopRegistration extends Model
{
    protected $guarded = [];
    protected $casts = ['paid_at' => 'datetime', 'terverifikasi' => 'boolean', 'hadir' => 'boolean'];

    public function workshop() { return $this->belongsTo(Workshop::class); }
    public function member() { return $this->belongsTo(Member::class); }
}
