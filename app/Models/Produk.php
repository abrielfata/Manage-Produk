<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'gambar',
    ];

    public function getImageUrlAttribute(): string
    {
        if ($this->gambar) {
            return asset('uploads/' . $this->gambar);
        }
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="120" height="90" viewBox="0 0 120 90"><rect fill="#f3f4f6" width="100%" height="100%"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#909ca6" font-family="Arial, Helvetica, sans-serif" font-size="12">No image</text></svg>';
        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }

    public function scopeSearch($query, $keyword)
    {
        if ($keyword) {
            return $query->where('nama_produk', 'like', '%' . $keyword . '%')
                         ->orWhere('kategori', 'like', '%' . $keyword . '%');
        }
        return $query;
    }
}