<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingAvailability extends Model
{
    protected $guarded = [];

    protected $casts = ['bisa' => 'boolean'];

    public function member() { return $this->belongsTo(Member::class); }
}
