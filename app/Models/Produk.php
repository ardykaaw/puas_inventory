<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $table = 'produks';
    protected $fillable = [
        'nama', 'kategori_id', 'kemasan', 'isi_per_kemasan', 'satuan', 'harga_modal', 'harga_jual'
    ];

    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function stokGudangs() { return $this->hasMany(StokGudang::class); }
    public function produkMasuks() { return $this->hasMany(ProdukMasuk::class); }
    public function produkKeluars() { return $this->hasMany(ProdukKeluar::class); }
}
