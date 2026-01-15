<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JualDetail extends Model
{
    use HasFactory;

    protected $table = "tbl_jual_detail";
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;
    
    protected $fillable = [
        'id',
        'no_jual',
        'id_produk',
        'nama_produk',
        'qty',
        'harga_jual',
        'jml_harga'
    ];

    public function jualHead()
    {
        return $this->belongsTo(JualHead::class, 'no_jual', 'no_jual');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
