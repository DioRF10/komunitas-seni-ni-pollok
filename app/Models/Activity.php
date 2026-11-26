<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date'];

    public function attendances() { return $this->hasMany(Attendance::class); }
}
