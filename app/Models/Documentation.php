<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documentation extends Model
{
    protected $guarded = [];
    protected $casts = ['publik' => 'boolean', 'file_paths' => 'array'];

    public function getUrlAttribute(): ?string
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    public function getPhotosAttribute(): array
    {
        $paths = $this->file_paths !== null ? $this->file_paths : ($this->file_path && $this->tipe === 'foto' ? [$this->file_path] : []);

        return array_slice(array_map(fn (string $path) => asset('storage/' . $path), $paths), 0, 7);
    }
}
