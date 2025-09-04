<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukMasuk extends Model
{
    use HasFactory;

    protected $table = 'produk_masuks';
    
    protected $fillable = [
        'produk_id',
        'gudang_id',
        'jumlah',
        'tanggal_masuk',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'jumlah' => 'integer',
    ];

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Relasi ke gudang
    public function gudang()
    {
        return $this->belongsTo(Gudang::class);
    }
}
