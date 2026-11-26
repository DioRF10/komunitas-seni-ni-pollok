<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date'];

    public function members() { return $this->belongsToMany(Member::class); }
}
