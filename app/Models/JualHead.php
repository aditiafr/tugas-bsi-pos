<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JualHead extends Model
{
    use HasFactory;

    protected $table = "tbl_jual_head";
    protected $primaryKey = 'no_jual';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'no_jual',
        'tgl_jual',
        'total',
        'keterangan',
        'jml_bayar',
        'kembali',
        'id_user'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'userid');
    }

    public function jualDetail()
    {
        return $this->hasMany(JualDetail::class, 'no_jual', 'no_jual');
    }
}
