<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = "tbl_produk";
    protected $primaryKey = 'id_produk';
    public $incrementing = false;
    public $timestamps = false;
    
    protected $fillable = [
        'id_produk',
        'barcode',
        'nama_produk',
        'harga_beli',
        'harga_jual',
        'stock',
        'satuan',
        'stock_min',
        'gambar'
    ];

    public function jualDetail()
    {
        return $this->hasMany(JualDetail::class, 'id_produk', 'id_produk');
    }
}
