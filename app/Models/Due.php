<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Due extends Model
{
    protected $guarded = [];
    protected $casts = ['paid_at' => 'datetime'];

    public function member() { return $this->belongsTo(Member::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
}
