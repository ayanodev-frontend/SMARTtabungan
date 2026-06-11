<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = ['id_rekening', 'id_kategori', 'id_target', 'nominal', 'keterangan', 'tanggal_transaksi'];

    public $timestamps = false;

    public function rekening() {
        return $this->belongsTo(Rekening::class, 'id_rekening', 'id_rekening');
    }

    public function kategori() {
        return $this->belongsTo(KategoriTransaksi::class, 'id_kategori', 'id_kategori');
    }

    public function targetImpian() {
        return $this->belongsTo(TargetImpian::class, 'id_target', 'id_target');
    }
}