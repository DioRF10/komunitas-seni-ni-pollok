<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal_lahir' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function dues() { return $this->hasMany(Due::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function events() { return $this->belongsToMany(Event::class); }
}
