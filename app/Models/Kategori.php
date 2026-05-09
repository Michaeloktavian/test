<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Kategori extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kategori';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
    ];

    /**
     * Auto-generate slug dari nama saat creating/updating.
     */
    protected static function booted(): void
    {
        static::saving(function ($kategori) {
            if (empty($kategori->slug) || $kategori->isDirty('nama')) {
                $kategori->slug = Str::slug($kategori->nama);
            }
        });
    }

    /**
     * Relasi: 1 kategori punya banyak layanan.
     */
    public function layanan()
    {
        return $this->hasMany(Layanan::class, 'kategori_id');
    }
}
