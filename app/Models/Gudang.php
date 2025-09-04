<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    use HasFactory;

    protected $table = 'gudangs';
    
    protected $fillable = [
        'nama',
        'lokasi',
        'kapasitas',
        'deskripsi',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
    ];

    // Relasi ke stok gudang
    public function stokGudangs()
    {
        return $this->hasMany(StokGudang::class);
    }

    // Relasi ke produk melalui stok gudang
    public function produks()
    {
        return $this->belongsToMany(Produk::class, 'stok_gudangs', 'gudang_id', 'produk_id');
    }

    // Relasi ke user
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Relasi ke produk masuk
    public function produkMasuks()
    {
        return $this->hasMany(ProdukMasuk::class);
    }

    // Relasi ke produk keluar
    public function produkKeluars()
    {
        return $this->hasMany(ProdukKeluar::class);
    }

    // Accessor untuk kapasitas terpakai
    public function getKapasitasTerpakaiAttribute()
    {
        return $this->stokGudangs()->count();
    }

    // Accessor untuk persentase kapasitas
    public function getPersentaseKapasitasAttribute()
    {
        if (!$this->kapasitas) {
            return 0;
        }
        
        $terpakai = $this->kapasitas_terpakai;
        return min(($terpakai / $this->kapasitas) * 100, 100);
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
              ->orWhere('lokasi', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%");
        });
    }
}
